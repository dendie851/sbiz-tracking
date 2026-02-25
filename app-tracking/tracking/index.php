<?php include 'indexRead.php' ?>

<?php ob_start(); ?>
<main role="main" class="container" >
  <div class="align-items-center p-3 my-3 text-white-50 bg-white rounded box-shadow" style="text-align: center;">
    <img class="mr-3" src="<?php echo $config['app']['validDomain'] ?><?php echo $config['app']['assets'] ?>image/tracking.png" alt="" width="100%" style="max-width: 450px">
    <div class="lh-100">
    </div>
  </div>

  <?php if(count($data) > 0): ?>
	  <div class="my-3 p-3 bg-purple rounded  text-white box-shadow" style="text-align: center;">    
	      <h1 style="font-size: 100%">No Sales Order <b><?php echo $salesOrder ?></h1>
	  </div>  

	  <div class="row d-flex justify-content-centers">
		    <div class="col-md-12">
		        <div class="main-card mb-3 card" style="min-height: 200px">
		            <div class="card-body">
		            	<?php if(!empty($data['date_order']) and ($data['date_order'] != '0000-00-00') ): ?>
			                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
			                    <div class="vertical-timeline-item vertical-timeline-element">
			                        <div> <span class="vertical-timeline-element-icon bounce-in"> <i class="badge badge-dot badge-dot-xl badge-warning"> </i> </span>
			                            <div class="vertical-timeline-element-content bounce-in">
			                                <p>Pembelian <span class="text-success"> : <?php echo date('d M Y',strtotime($data['date_order'])) ?></span></p> 
			                                <span class="vertical-timeline-element-date">Tahap</span>
			                                <div>
			                                	<span class="badge badge-success" style="padding:10px; font-size: 12px">Pesanan telah kami terima </span>
			                                	<div style="margin-top:10px; color: #adb5bd"> Nama Sales: <?php echo $data['sales_name'] ?></div>
			                                </div>
			                            </div>
			                        </div>
			                    </div>
			                </div>
			            <?php endif; ?>    
		            	<?php if(!empty($data['date_payment']) and ($data['date_payment'] != '0000-00-00') ): ?>
			                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
			                    <div class="vertical-timeline-item vertical-timeline-element">
			                        <div> <span class="vertical-timeline-element-icon bounce-in"> <i class="badge badge-dot badge-dot-xl badge-success"> </i> </span>
			                            <div class="vertical-timeline-element-content bounce-in">
			                                <p>Pembayaran <span class="text-success"> : <?php echo date('d M Y',strtotime($data['date_payment'])) ?></span></p> 
			                                <div>
			                                	<?php if($data['status_payment'] == '1'): ?>
			                                		<span class="badge badge-success" style="padding:10px; font-size: 12px">Pembayaran sudah di validasi</span>
			                                	<?php else: ?>	                                		
			                                		<span class="badge badge-danger" style="padding:10px; font-size: 12px">Pembayaran belum di validasi</span>
			                                	<?php endif; ?>	
			                                </div>
			                                <span class="vertical-timeline-element-date">Tahap</span>
			                            </div>
			                        </div>
			                    </div>
			                </div>
			            <?php endif; ?>    
		            	<?php if(!empty($data['date_packing']) and ($data['date_packing'] != '0000-00-00') ): ?>		            
		                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
		                    <div class="vertical-timeline-item vertical-timeline-element">
		                        <div> <span class="vertical-timeline-element-icon bounce-in"> <i class="badge badge-dot badge-dot-xl badge-danger"> </i> </span>
		                            <div class="vertical-timeline-element-content bounce-in">
		                                <p>Pengemasan <span class="text-success"> : <?php echo date('d M Y',strtotime($data['date_packing'])) ?></span></p> 
		                                <div>
		                                	<span class="badge badge-success" style="padding:10px; font-size: 12px">Pesanan Anda sedang dikemas</span>
		                                </div>
		                                <span class="vertical-timeline-element-date">Tahap</span>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            <?php endif; ?>
		            <?php if(!empty($data['date_shipping']) and ($data['date_shipping'] != '0000-00-00') ): ?>	            
		                <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
		                    <div class="vertical-timeline-item vertical-timeline-element">
		                        <div> <span class="vertical-timeline-element-icon bounce-in"> <i class="badge badge-dot badge-dot-xl badge-info"> </i> </span>
		                            <div class="vertical-timeline-element-content bounce-in">
		                                <p>Pengiriman <span class="text-success"> : <?php echo date('d M Y',strtotime($data['date_shipping'])) ?></span></p> 
		                                <div>
		                                	<span class="badge badge-success" style="padding:10px; font-size: 12px">Pesanan Anda sudah dikirim</span>
		                                	<div style="margin-top:10px; color: #adb5bd"> No Resi : <?php echo strlen($data['no_resi']) > 0 ? $data['no_resi'] : '-' ?>  <br />Ekspedisi: <?php echo $data['expedition_name'] ?></div>
		                                </div>
		                                <span class="vertical-timeline-element-date">Tahap </span>
		                            </div>
		                        </div>
		                    </div>
		                </div>
		            <?php endif; ?>    
		            </div>
		        </div>
		    </div>
	  </div>  
  <?php else : ?>
    <div class="alert alert-danger" role="alert" style="text-align: center;">
  	   Tracking pesanan tidak ditemukan
	</div>
  <?php endif; ?>	  
</div>


<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include_once 'app-tracking/template/main.php' ?>

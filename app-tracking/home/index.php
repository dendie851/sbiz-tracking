<?php include 'indexRead.php' ?>

<?php ob_start(); ?>

<main role="main" class="container" >
  <div class="align-items-center p-3 my-3 text-white-50 bg-white rounded box-shadow" style="text-align: center;">
    <img class="mr-3" src="<?php echo $config['app']['assets'] ?>image/tracking.png" alt="" height="150">
    <div class="lh-100">
    </div>
  </div>

  <div class="my-3 p-3 bg-purple rounded  text-white box-shadow" style="text-align: center;">    
      <h1 style="font-size: 25px">Selamat Datang Tracking Order SBiZ</h1>
  </div>  
</div>


<?php $templateContent = ob_get_contents(); ?>
<?php ob_end_clean(); ?>

<?php include_once 'app-tracking/template/main.php' ?>

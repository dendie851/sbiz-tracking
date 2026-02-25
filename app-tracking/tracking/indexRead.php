<?php 
	include_once 'sbiz/lib/general.class.php';
	include_once 'sbiz/lib/connection.php';

	//echo base64_encode('21008231'); exit;
	try {
		$globalUri = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
		$salesOrder = general::secureInput(base64_decode(trim($globalUri[count($globalUri)-1])));

		$query = "select so.*,
				  (select m.name from member as m where m.id = u.member_id ) as sales_name, 
				  (select e.name from expedition as e where e.id = so.expedition_id ) as expedition_name 
		          from sales_order as so
		          left join user as u
		           on u.id = so.sales_id
				  where no_order = '{$salesOrder}' and is_delete = '0'";
		$result = $globalConDBMySQL->query($query) or die(mysqli_error());
		if($result->num_rows == 1) {
			$rst = $result->fetch_all(MYSQLI_ASSOC);
			$data = $rst[0];
		} else { 
			$data = array();
		}
	}
    catch (\Exception $e) {
		$data = array();
  	}  
		
	include_once 'sbiz/lib/connection-close.php';	
?>

<?php	
	//error_reporting(E_ERROR | E_WARNING | E_PARSE);

	//Database MYSQL Connection 
	$config['dbMySQL']['server'] = 'localhost';				        		    //ipaddress server database MySQL
	$config['dbMySQL']['username'] = 'root';				    				//username database MySQL
	$config['dbMySQL']['password'] = '';					        			//password database MySQL
	$config['dbMySQL']['database'] = 'sbiz_ol';			    					//database name MySQL

	//Application Setting
	$config['app']['name']  	 	= 'Tracking Order';						    //SBiZ-Framework
	$config['app']['index']		 	= ''; 									    //index.php				
	$config['app']['domain']	 	= 'http://'.$_SERVER['SERVER_NAME']; 				      				  	
	$config['app']['path']  	 	= 'SBiZ-OL-Tracking';		  	     		//sub folder
	$config['app']['homepage']   	= 'app-tracking/home/index';    	    	//Primary home page
	$config['app']['imagefolder']   = '';    	  		   					    //Image folder for upload file to server

	$config['app']['language']   	= 'en';    	  		   					    //Default languange app
	$config['app']['assets']   		= 'app-tracking/assets/';      	

	$config['app']['fromIp']   		= '';  
	$config['app']['validDomain']   = $config['app']['domain'].'/'.$config['app']['path'].'/';  

?>

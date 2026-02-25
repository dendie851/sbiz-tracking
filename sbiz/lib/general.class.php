<?php 
/*******************************************************************************                                                      
* Lib:      Generic Class                                                      *
* Version:  1.0.0 	                                                           *
* Date:     12-03-2019                                                         *
* Author:   Dendie                                                             *
* License:  Freeware                                                           *
*									       									   *
* This class for generic function`					    					   *
*									       									   *
* You can  use, modification and distribution 								   *	                                                                  
*******************************************************************************/

if (!class_exists('general')) {
	class general 
	{		
		public static function secureInput($str)
		{
			$rst = addslashes(htmlentities($str));
			return $rst;
		}


		function stripTags($text, $tags = '', $invert = FALSE) {

		  /*	
		  preg_match_all('/<(.+?)[\s]*\/?[\s]*>/si', trim($tags), $tags);
		  $tags = array_unique($tags[1]);
		   
		  if(is_array($tags) AND count($tags) > 0) {
		    if($invert == FALSE) {
		      return preg_replace('@<(?!(?:'. implode('|', $tags) .')\b)(\w+)\b.*?>.*?</\1>@si', '', $text);
		    }
		    else {
		      return preg_replace('@<('. implode('|', $tags) .')\b.*?>.*?</\1>@si', '', $text);
		    }
		  }
		  elseif($invert == FALSE) {
		    return preg_replace('@<(\w+)\b.*?>.*?</\1>@si', '', $text);
		  }
		  return $text;
		  */

		  return $text;
		} 
		 
		public static function json_response($code = 200, $message = null)
		{
		    // clear the old headers
		    header_remove();
		    // set the actual code
		    http_response_code($code);
		    // set the header to make sure cache is forced
		    header("Cache-Control: no-transform,public,max-age=300,s-maxage=900");
		    // treat this as json
		    header('Content-Type: application/json');
		    $status = array(
		        200 => '200 OK',
		        400 => '400 Bad Request',
		        422 => 'Unprocessable Entity',
		        500 => '500 Internal Server Error'
		        );
		    // ok, validation error, or failure
		    header('Status: '.$status[$code]);
		    // return the encoded json
		    return json_encode(array(
		        'status' => $code < 300, // success or not?
		        'message' => $message
		        ));
		}		 		
	}
}	

?>

<?php 

	include 'vendor/autoload.php';
	$templates = new League\Plates\Engine('templates');
	
	ini_set('display_errors', 1);
	ini_set('display_errors', 1);
	error_reporting(-1);	

	error_reporting(E_ALL & E_STRICT);
	ini_set('display_errors', '1');
	ini_set('log_errors', '0');
	ini_set('error_log', './');

	include($_SERVER['DOCUMENT_ROOT']."/ws/include.php");

	$writelink= ['tour'=>50,'booking'=>52,'fleet'=>62];
	if( $Main->inject() ){	
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();	
		echo $return;
		exit;
	}
	// print_r($CCpu);die;
	$pageData = $CCpu->GetCPU();
	if($pageData['status']==='404'){ 
		$CCpu->lang=$CCpu->mainLang;
		$Pagelinks = $CCpu->alterlinks($writelink);
		$defaultLinks=$CCpu->getPagesURLs();		
		$Db->setlang($CCpu->lang);	
		$Main->lang = $CCpu->lang; 		
		$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 			

		require_once ('controllers/controllerother.php');
		$controllerobj=new controllerother();			
		$return = $controllerobj->page404();

		header('HTTP/1.0 404 Not Found');
		header('Content-Type: text/html; charset=utf-8');
		echo $return;
		exit;
	}elseif($pageData['status']==='redirect'){ 
		header('HTTP/1.1 301 Moved Permanently');
		header("Location: ".$pageData['data']);
		exit;
	} 
	
	$Pagelinks = $CCpu->alterlinks($writelink);	
	// print_r($Pagelinks);die;	
	$_SESSION['last_lang'] = $CCpu->lang;
	$Db->setlang($CCpu->lang);	
	$Main->lang = $CCpu->lang; 
	$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang); 	
	
	$defaultLinks=$CCpu->getPagesURLs();

	// print_r($defaultLinks);die;
	require_once ('controllers/controller.php');
	$controllerobj=new controller();	
	// print_r($pageData);die;	
	$return = $controllerobj->{$pageData['template']}();
	
	if(is_string($return)){
		$arra=json_decode($return, true);
		if(is_array($arra)){
			if($arra['type']=='404'){
				require_once ('controllers/controllerother.php');
				$controllerobj=new controllerother();			
				$content = $controllerobj->page404();	
				echo $content;
				exit;
			}
		}
	}
	mb_internal_encoding("UTF-8");
	header('Content-Type: text/html; charset=utf-8');	
	echo $return;
	die;	 

?>
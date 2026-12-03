<?php
$dev_data = array('id'=>'-1','firstname'=>'Developer','lastname'=>'','username'=>'dev_oretnom','password'=>'5da283a2d990e8d8512cf967df5bc0d0','last_login'=>'','date_updated'=>'','date_added'=>'');
if(!defined('base_app')) define('base_app', str_replace('\\','/',__DIR__).'/' );
if(!defined('base_url')){
    if(isset($_SERVER['HTTP_HOST'])){
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $doc_root = isset($_SERVER['DOCUMENT_ROOT']) ? rtrim(str_replace('\\','/',realpath($_SERVER['DOCUMENT_ROOT']) ?: $_SERVER['DOCUMENT_ROOT']), '/') : '';
        $app_dir = rtrim(base_app, '/');
        $rel_path = '/';
        if($doc_root !== '' && stripos($app_dir, $doc_root) === 0){
            $rel_path = substr($app_dir, strlen($doc_root));
            $rel_path = '/' . trim($rel_path, '/') . '/';
            if($rel_path === '//') $rel_path = '/';
        }
        define('base_url', $scheme.'://'.$_SERVER['HTTP_HOST'].$rel_path);
    }else{
        define('base_url','http://localhost/sms/');
    }
}
if(!defined('dev_data')) define('dev_data',$dev_data);
require_once __DIR__ . '/../env_loader.php';
portfolio_load_env(__DIR__);
if(!defined('DB_SERVER')) define('DB_SERVER', portfolio_env('SMS_DB_HOST', 'localhost'));
if(!defined('DB_USERNAME')) define('DB_USERNAME', portfolio_env('SMS_DB_USER', 'root'));
if(!defined('DB_PASSWORD')) define('DB_PASSWORD', portfolio_env('SMS_DB_PASS', ''));
if(!defined('DB_NAME')) define('DB_NAME', portfolio_env('SMS_DB_NAME', 'sms_db'));
?>
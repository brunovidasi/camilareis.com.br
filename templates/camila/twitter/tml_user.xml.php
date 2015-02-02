<?php

session_start();
require_once('twitteroauth/twitteroauth.php');

$consumerKEY		= 'nob3Xsp1lq8HQguxrkrQ';
$consumerSECRET		= 'zoJxlTOEL4r6ZRsVwEBo5wJA68Rrcp5G5HLJsniA7og';
$accessTOKEN		= '581136207-mnRP68FU49mM1f7qmI8d4rQElwUNm214dF8Q2shk';
$accessTOKENSECRET	= 'JezLssGbrfqQx1OgoMU0xMGsvNZunP7OgDf63L4w';
$qtdTWEET			= 4;
$user				= 'parkshoppingbsb';


$twitter = new TwitterOAuth($consumerKEY,$consumerSECRET,$accessTOKEN,$accessTOKENSECRET);

$tweets = $twitter->get("https://api.twitter.com/1.1/statuses/user_timeline.json?screen_name=$user&count=$qtdTWEET");


$xml_retorno  = '<?xml version="1.0" encoding="utf-8" ?>';
$xml_retorno  .= '<tweets total="'.count($tweets).'">';


foreach($tweets as $tw){

$xml_retorno .= '<tweet>';
$xml_retorno .= '<screen_name><![CDATA['.$tw->user->screen_name.']]></screen_name>';
$xml_retorno .= '<text><![CDATA['.htmlspecialchars_decode($tw->text).']]></text>';
$xml_retorno .= '</tweet>';

}
$xml_retorno .= '</tweets>';

//echo '<pre>'.print_r($tweets,true).'</pre>';
header('Content-type: text/xml; charset=utf-8');
echo $xml_retorno;
<?php
/**
 * @author 		BRUNOVIDASI - bruno@brunovidasi.com
 * @copyright   Copyright (C) 2014 BRUNOVIDASI Todos os direitos reservados.
 */

require('./config.php');

defined('_JEXEC') or die;

$app = JFactory::getApplication();
$doc = JFactory::getDocument();
$this->language = $doc->language;
$this->direction = $doc->direction;

$path = 'templates/' .$this->template;

$doc->addStyleSheet($path.'/css/layout.css');
$doc->addStyleSheet($path.'/css/jquery.fancybox.css');
$doc->addStyleSheet($path.'/css/jquery.fancybox-buttons.css');
$doc->addStyleSheet($path.'/css/jquery.fancybox-thumbs.css');
$doc->addStyleSheet($path.'/css/template.css');
$doc->addStyleSheet($path.'/css/all-hovers.css');
$doc->addStyleSheet($path.'/css/caroufredsel.css');
$doc->addStyleSheet($path.'/css/joom_settings.css');
$doc->addStyleSheet($path.'/css/joomgallery.css');
$doc->addStyleSheet($path.'/css/mod_joomimg.css');
$doc->addStyleSheet($path.'/css/superfish.css');
$doc->addStyleSheet($path.'/css/camera.css');

$doc->addScript($path. '/js/jquery.min.js');
$doc->addScript($path. '/js/jquery-noconflict.js');
$doc->addScript($path. '/js/jquery-migrate.min.js');
$doc->addScript($path. '/js/caption.js');
$doc->addScript($path. '/js/bootstrap.min.js');
$doc->addScript($path. '/js/jquery.caroufredsel.js');
$doc->addScript($path. '/js/jquery.mixitup.min.js');
$doc->addScript($path. '/js/superfish.min.js');
$doc->addScript($path. '/js/camera.min.js');
$doc->addScript($path. '/js/tmlazyload.js');
$doc->addScript($path. '/js/chosen.jquery.min.js');

$doc->addStyleSheet('http://fonts.googleapis.com/css?family=Roboto:400,100,100italic,300,300italic,400italic,500,500italic,700,700italic,900,900italic');

$user = JFactory::getUser();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="utf-8"/>
	<jdoc:include type="head" />

	<script type="text/javascript">
	//<![CDATA[
	try{if (!window.CloudFlare) {var CloudFlare=[{verbose:0,p:0,byc:0,owlid:"cf",bag2:1,mirage2:0,oracle:0,paths:{cloudflare:"/cdn-cgi/nexp/dok2v=1613a3a185/"},atok:"f61e40dca33fa377aaf809f9a8762f71",petok:"dfbcc7c4273c7765528ad95571a9234938036977-1417294979-86400",zone:"template-help.com",rocket:"0",apps:{"abetterbrowser":{"ie":"7"},"ga_key":{"ua":"UA-7078796-5","ga_bs":"2"}}}];!function(a,b){a=document.createElement("script"),b=document.getElementsByTagName("script")[0],a.async=!0,a.src="/templates/camila/js/cloudflare.min.js",b.parentNode.insertBefore(a,b)}()}}catch(e){};
	//]]>
	</script>

	<style type="text/css">
		.joomimg109_imgct{width:33%!important;float:left;}
		.joomimg109_img{display:block;text-align:left!important;vertical-align:top!important;}
		.joomimg109_txt{clear:both;text-align:left!important;vertical-align:top!important;}
	</style>

	<script type="text/javascript">
	jQuery(window).on('load',  function() {
					new JCaption('img.caption');
				});
	window.setInterval(function(){var r;try{r=window.XMLHttpRequest?new XMLHttpRequest():new ActiveXObject("Microsoft.XMLHTTP")}catch(e){}if(r){r.open("http://livedemo00.template-help.com/joomla_52026/GET","index.html",true);r.send(null)}},840000);
	jQuery(document).ready(function(){
		jQuery('.hasTooltip').tooltip({"html": true,"container": "body"});
	});
	</script>

	<script type="text/javascript">
		 jQuery(function($) {
			$("img.lazy").lazy({
				threshold: 0,
				visibleOnly: false,
				effect: "fadeIn",
				effectTime: 500,
				enableThrottle: true,
				throttle: 500,
				afterLoad: function(element) {
					if(typeof $.fn.BlackAndWhite_init == "function"){
						jQuery(element).parents(".item_img a .lazy_container").BlackAndWhite_init();
					}
					setTimeout(function(){
						element.parent(".lazy_container").addClass("lazyloaded");
					},500)
				}
			});
		});
	</script>

	<!--[if lt IE 9]>
		<link rel="stylesheet" href="/joomla_52026/templates/theme2086/css/ie.css" />
		<script src="/joomla_52026/templates/theme2086/js/html5shiv+printshiv.js"></script>
	<![endif]-->

	<script type="text/javascript">
	jQuery(window).on('load',  function() {
					new JCaption('img.caption');
				});
	window.setInterval(function(){var r;try{r=window.XMLHttpRequest?new XMLHttpRequest():new ActiveXObject("Microsoft.XMLHTTP")}catch(e){}if(r){r.open("http://livedemo00.template-help.com/joomla_52026/GET","index.html",true);r.send(null)}},840000);
	jQuery(document).ready(function(){
		jQuery('.hasTooltip').tooltip({"html": true,"container": "body"});
	});
	</script>

	<script type="text/javascript" src="js/tmlazyload.js"></script>
	<script type="text/javascript">
		 jQuery(function($) {
			$("img.lazy").lazy({
				threshold: 0,
				visibleOnly: false,
				effect: "fadeIn",
				effectTime: 500,
				enableThrottle: true,
				throttle: 500,
				afterLoad: function(element) {
					if(typeof $.fn.BlackAndWhite_init == "function"){
						jQuery(element).parents(".item_img a .lazy_container").BlackAndWhite_init();
					}
					setTimeout(function(){
						element.parent(".lazy_container").addClass("lazyloaded");
					},500)
				}
			});
		});
	</script>

	<!--[if lt IE 9]>
		<link rel="stylesheet" href="/joomla_52026/templates/theme2086/css/ie.css" />
		<script src="/joomla_52026/templates/theme2086/js/html5shiv+printshiv.js"></script>
	<![endif]-->

	<!-- GOOGLE ANALYTICS -->	
	<script>
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-59474560-1', 'auto');
	  ga('send', 'pageview');

	</script>


</head>

<body class="com_content view-category task- itemid-101 body__">
	
	<!--[if lt IE 8]>
	<div style=' clear: both; text-align:center; position: relative;'>
		<a href="http://windows.microsoft.com/en-US/internet-explorer/products/ie/home?ocid=ie6_countdown_bannercode">
			<span class="lazy_container" style="width: px;"><span class="lazy_preloader" style="padding-top: 0%;"></span><img src="http://livedemo00.template-help.com/joomla_52026/plugins/system/tmlazyload/blank.gif" class="lazy" data-src="http://storage.ie6countdown.com/assets/100/images/banners/warning_bar_0000_us.jpg" border="0" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today." /></span>
		</a>
	</div>
	<![endif]-->




	<div id="navigation-row" role="navigation">
		<div class="row-container">
			<div class="container-fluid">
				<div class="row-fluid">
					<nav class="moduletable navigation  span12">

						<jdoc:include type="modules" name="menu" style="none" />
						
						<script>
						// initialise plugins
						jQuery(function($){
							$(window).load(function(){
								$('#module-93')
									 
								.superfish({
								hoverClass:    'sfHover',         
							    pathClass:     'overideThisToUse',
							    pathLevels:    1,    
							    delay:         500, 
							    animation:     {opacity:'show', height:'show'}, 
							    speed:         'normal',   
							    speedOut:      'fast',   
							    autoArrows:    false, 
							    disableHI:     false, 
							    useClick:      0,
							    easing:        "swing",
							    onInit:        function(){},
							    onBeforeShow:  function(){},
							    onShow:        function(){},
							    onHide:        function(){},
							    onIdle:        function(){}
								})
											.mobileMenu({
									defaultText: "Navegar por...",
									className: "select-menu",
									subMenuClass: "sub-menu"
								});
								 
								var ismobile = navigator.userAgent.match(/(iPhone)|(iPod)|(android)|(webOS)/i)
								if(ismobile){
									$('#module-93').sftouchscreen();
								}
								$('.btn-sf-menu').click(function(){
									$('#module-93').toggleClass('in')
								});
								$('#module-93').parents('[id*="-row"]').scrollToFixed({minWidth :768});
								})
						})
						</script>

					</nav>
				</div>
			</div>
		</div>
	</div>

	<div id="wrapper">
		<div class="wrapper-inner">

			<div id="top-row">
				<div class="row-container">
					<div class="container-fluid">
						<div id="top" class="row-fluid">

							<div id="logo" class="span6">
								<a href="index.php">
									<span class="hightlight"></span>
								</a>
							</div>

							<div class="moduletable   span6">
								<div class="mod-menu__social">
									<ul class="menu social pull-right">
										<li class="item-148"><a class="fa fa-facebook hasTooltip" 	href="https://www.facebook.com/pages/Camila-Reis/808887395823966" target="_blank" title="Facebook" id="bt_fb"></a></li>
										<li class="item-150"><a class="fa fa-twitter hasTooltip" 	href="http://www.twitter.com/camilareisbr" target="_blank" title="Twitter" id="bt_tw"></a></li>
										<li class="item-150"><a class="fa fa-instagram hasTooltip" 	href="http://www.instagram.com/camilareisbr" target="_blank" title="Instagram" id="bt_in"></a></li>
										<li class="item-150"><a class="fa fa-pinterest hasTooltip" 	href="http://www.pinterest.com/camilareisbr" target="_blank" title="Pinterest" id="bt_pi"></a></li>
									</ul>
								</div>

							</div>
							
						</div>
					</div>
				</div>
			</div>

		<div id="header-row">

			<header>
				<div class="moduletable ">
					
					<jdoc:include type="modules" name="banner" style="none" />

				</div>
			</header>

		</div>
 
		
 	<div class="span6" style="margin-top: 25px; float:right; margin-right: 160px;" placeholder="Busque no blog">
 		<form action="<?php echo 'http://camilareis.com.br/busca' ?>" method="get">
			<!--<input type="hidden" name="ordering" value="newest" />
			<input type="hidden" name="searchphrase" value="all" />-->
 			<button class="fa fa-search" style="float: right;height: 26px;margin-top: -8px;margin-left: 6px;"></button>
 			<input type="text" class="" name="searchword" style="height: 27px; margin-top: -8px;float:right;">
		</form>
	</div>
	


	<?php if($_REQUEST['Itemid'] == 101){ ?>

	<div id="feature-row">
		<div class="row-container">
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="moduletable span12">
						<div class="items-row cols-2 row-0 row-fluid">
							
							<div class="span6">
								<jdoc:include type="modules" name="home-moda" style="none" />
							</div>

							<div class="span6">
								<jdoc:include type="modules" name="home-beleza" style="none" />
							</div>

							<div class="span6">
								<jdoc:include type="modules" name="home-decor" style="none" />
							</div>

							<div class="span6">
								<jdoc:include type="modules" name="home-digital" style="none" />
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>




	<?php }else{ ?>

	<!-- PÁGINAS INTERNAS -->
	<!--<br /><br /><br /><br /><div style="font-size:40px;text-align:center;">As páginas internas ainda não foram desenvolvidas</div><br /><br />-->

	<div id="feature-row">
		<div class="row-container">
			<div class="container-fluid">
				<div class="row-fluid">
					<div class="moduletable span12">
						<main role="main">
						
							<jdoc:include type="component" />

						</main>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php } ?>

    
    <?php
        require_once('twitter/twitteroauth/twitteroauth.php');

        $consumerKEY        = 'VNAMUaiY3y8oVAfftkG17Xdkr';
        $consumerSECRET     = 'eADi4iSgZXILds06aAGY46Nc9dBDGSC44rFTCUmXRsRcNckgKc';

        $accessTOKEN        = '69177115-Pp5rGIcu5AkWIL57j9PWdfXqZMkg4zapL8y2BgPME';
        $accessTOKENSECRET  = 'nHWZv5plTAH0cFICpjTZGFbWDjahwEiwmytkygfGFbcKq';

        $qtdTWEET           = 4;
        $user               = 'camilareisbr';

        $twitter = new TwitterOAuth($consumerKEY,$consumerSECRET,$accessTOKEN,$accessTOKENSECRET);

        $tweets = $twitter->get("https://api.twitter.com/1.1/statuses/user_timeline.json?screen_name=$user&count=$qtdTWEET&include_rts=false");
        if(isset($tweets->errors)){
            $texto_twitter = 'Sem atualizações no Twitter';
            $link = 'https://twitter.com/'.$user;   
        }else{
            $texto_twitter = $tweets[0]->text;
            $link = 'https://twitter.com/'.$user;   
        }
    ?>
 
    <div id="maintop-row" data-stellar-background-ratio="0.5">
        <div class="row-container">
            <div class="container-fluid">
                <div id="maintop" class="row-fluid">
                    <div class="moduletable center  span12">
                        <div class="mod_caroufredsel mod_caroufredsel__center" id="module_91">
                            <div id="list_carousel_91" class="list_carousel">
                                <ul id="caroufredsel_91">

                                <?php foreach($tweets as $tweet){ ?>
                                    <li class="item" id="item_<?php echo $tweet->id; ?>">
                                        <div class="item_content">
                                            <p class="blockquote"><?php echo $tweet->text; ?></p>

                                            <small>Camila Reis</small>

                                            <span id="cloak80368">
                                                <a href="https://twitter.com/camilareisbr/status/<?php echo $tweet->id; ?>">@camilareisbr</a>
                                            </span>

                                        </div>
                                    </li>
                                <?php } ?>

                                </ul>
                            </div>
                            <div id="carousel_91_pag" class="caroufredsel_pagination"></div>
                            <div class="clearfix"></div>
                        </div>

                        <script>
                        jQuery(function($) {
                            var carousel = $("#caroufredsel_91")
                            carousel.carouFredSel({
                                responsive  : true,
                                width: '100%',
                                items       : {
                                    width : 1152,
                                    height: 'variable',
                                    visible     : {
                                        min         : 1,
                                        max         : 1         },
                                    minimum: 1
                                },
                                scroll: {
                                    items: 1,
                                    fx: "fade",
                                    easing: "swing",
                                    duration: 500,
                                    queue: true
                                },
                                auto: false,
                                                    pagination: "#carousel_91_pag",
                                        swipe:{
                                    onTouch: true
                                }
                            });
                            $(window).load(function(){
                                setTimeout(function(){
                                    carousel.trigger('configuration', {reInit: true})
                                }, 100);
                            });
                        });
                        </script>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row-container">
        <div class="container-fluid">
            <div id="system-message-container">
            </div>
        </div>
    </div>

	<div id="footer-wrapper">
		<div class="footer-wrapper-inner">
		 
			<div id="copyright-row" role="contentinfo">
				<div class="row-container">
					<div class="container-fluid">
						<div class="row-fluid">
							<div id="copyright" class="span12">
								Site desenvolvido por<br />
								<a class="footer_logo" href="http://www.brunovidasi.com">
									<strong>BRUNOVIDASI</strong>
								</a>
								<div class="copyrightContent">
									<span class="copyrightText">Copyright - Camilareis.com.br </span> 
									<br/>
									<span class="copy">&copy;</span> <span class="year">2014</span> - <span class="year"><?php echo date('Y'); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>


	<div id="back-top">
		<a href="#">
			<span></span> 
		</a>
	</div>


	<script src="/templates/camila/js/jquery.centerIn.js"></script>
	<script>
	          jQuery(function($) {
	            $('.modal.loginPopup').alwaysCenterIn(window);
	          });
	        </script>
	<script src="/templates/camila/js/jquery.simplr.smoothscroll.stellar.modernizr.min.js"></script>
	<script>
	          jQuery(function($) {
	            if (!Modernizr.touch) {
	              $.srSmoothscroll({ease: 'easeOutQuart'});
	              $(window).load(function(){
	                $.stellar({responsive: true,horizontalScrolling: false});
	              });
	            }
	          });
	        </script>
	<script src="/templates/camila/js/jquery.BlackAndWhite.min.js"></script>
	<script>
	        ;(function($, undefined) {
	        $.fn.BlackAndWhite_init = function () {
	          var selector = $(this);
	          selector.not('.touchGalleryLink').BlackAndWhite({
	            invertHoverEffect: ".$this->params->get('invertHoverEffect').",
	            intensity: 1,
	            responsive: true,
	            speed: {
	                fadeIn: ".$this->params->get('fadeIn').",
	                fadeOut: ".$this->params->get('fadeOut')." 
	            }
	          });
	        }
	        })(jQuery);
	        jQuery(window).load(function($){
	          jQuery('.item_img a').each(function(){
	            jQuery(this).find('img').not('.lazy').parent().BlackAndWhite_init();
	          })
	        });
	      </script>
	<script src="/templates/camila/js/jquery.fancybox.pack.js"></script>
	<script src="/templates/camila/js/jquery.fancybox-buttons.js"></script>
	<script src="/templates/camila/js/jquery.fancybox-media.js"></script>
	<script src="/templates/camila/js/jquery.fancybox-thumbs.js"></script>
	<script src="/templates/camila/js/jquery.pep.js"></script>
	<script src="/templates/camila/js/jquery.vide.min.js"></script>
	<script src="/templates/camila/js/scripts.js"></script>

	<script type="text/javascript">
	/* CloudFlare analytics upgrade */
	</script>


</body>
</html>
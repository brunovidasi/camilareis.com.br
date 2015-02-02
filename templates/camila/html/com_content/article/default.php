<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_content
 *
 * @copyright   Copyright (C) 2005 - 2014 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::addIncludePath(JPATH_COMPONENT . '/helpers');

// Create shortcuts to some parameters.
$params  = $this->item->params;
$images  = json_decode($this->item->images);
$urls    = json_decode($this->item->urls);
$canEdit = $params->get('access-edit');
$user    = JFactory::getUser();
$info    = $params->get('info_block_position', 0);
$urlabsoluta = JURI::current();
JHtml::_('behavior.caption');
$useDefList = ($params->get('show_modify_date') || $params->get('show_publish_date') || $params->get('show_create_date')
	|| $params->get('show_hits') || $params->get('show_category') || $params->get('show_parent_category') || $params->get('show_author'));

?>

<article class="page-item page-item__blog page-item__ span8 <?php echo $this->pageclass_sfx; ?>">

	<header class="item_header">
		<h4 class="item_title">
			<?php echo $this->item->title; ?>
		</h4>	
	</header>

	<div class="item_info">
		<dl class="item_info_dl">
			<dt class="article-info-term"></dt>

			<dd>
				<address class="item_createdby"> Camila Reis</address>
			</dd>

			<dd>
				<?php
					list($data, $hora)	= explode(" ", $this->item->publish_up); 
					list($y, $m, $d)	= explode('-', $data);
					list($h, $i, $s) 	= explode(":", $hora);
				?>
				<time datetime="<?php echo $this->item->publish_up; ?>" class="item_published"> <?php echo $d.'/'.$m.'/'.$y.' | '. $h.':'.$i; ?></time>

			</dd>
		</dl>
	</div>

	<div class="item_fulltext">
		<?php echo $this->item->text; ?>
	</div>

	<div class="addthis_toolbox addthis_default_style ">

		<a class="addthis_button_google_plusone" g:plusone:size="medium"></a>

		<a class="addthis_button_facebook_share" fb:share:layout="button_count"></a> 

		<a class="addthis_button_facebook_like" fb:like:layout="button_count"></a>

		<a class="addthis_button_tweet"></a>

		<a class="addthis_button_pinterest_pinit" pi:pinit:layout="horizontal"></a>

		<a class="addthis_counter addthis_pill_style"></a></div>

  		<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-4d89903e1583a34e"></script>

  	<br /><br />

	<?php

	$document	= &JFactory::getDocument();
	$renderer	= $document->loadRenderer('modules');
	$options	= array('style' => 'none');

	if($this->item->catid == 9 || $this->item->catid == 10 || $this->item->catid == 11){
		$position	= 'relacionados-moda';
		echo $renderer->render('relacionados-moda', $options, null);
	}

	elseif($this->item->catid == 12 || $this->item->catid == 13 || $this->item->catid == 14){
		$position	= 'relacionados-beleza';
		echo $renderer->render('relacionados-beleza', $options, null);
	}

	elseif($this->item->catid == 15 || $this->item->catid == 16 || $this->item->catid == 17){
		$position	= 'relacionados-decor';
		echo $renderer->render('relacionados-decor', $options, null);
	}

	elseif($this->item->catid == 18 || $this->item->catid == 19 || $this->item->catid == 20){
		$position	= 'relacionados-digital';
		echo $renderer->render('relacionados-digital', $options, null);
	}

	elseif($this->item->catid == 21 || $this->item->catid == 22 || $this->item->catid == 23 || $this->item->catid == 24){
		$position	= 'relacionados-consultoria';
		echo $renderer->render('relacionados-consultoria', $options, null);
	}

	?>

	<div class="comentarios">

		<div id="fb-root"></div>
		<script>(function(d, s, id) {
		  var js, fjs = d.getElementsByTagName(s)[0];
		  if (d.getElementById(id)) return;
		  js = d.createElement(s); js.id = id;
		  js.src = "//connect.facebook.net/pt_BR/sdk.js#xfbml=1&appId=286890161520777&version=v2.0";
		  fjs.parentNode.insertBefore(js, fjs);
		}(document, 'script', 'facebook-jssdk'));</script>

		<div class="fb-comments" data-href="<?php echo $urlabsoluta; ?>" data-width="100%" data-numposts="5" data-colorscheme="light"></div>
	
	</div>


</article>


<div class="span4">
	<div class="" style="text-align:center;">

		<?php #Plugin Facebook ?>
		<iframe src="//www.facebook.com/plugins/likebox.php?href=https%3A%2F%2Fwww.facebook.com%2Fpages%2FCamila-Reis%2F808887395823966&amp;width&amp;height=590&amp;colorscheme=light&amp;show_faces=true&amp;header=true&amp;stream=true&amp;show_border=true&amp;appId=286890161520777" scrolling="no" frameborder="0" style="border:none; overflow:hidden; height:590px;" allowTransparency="true"></iframe>
		
		<br/><br/>

		<?php #Plugin Instagram ?>
		<h4 class="item_title item_title__center visible-first visible">
			<a href="http://www.instagram.com/camilareisbr">@camilareisbr</a>
		</h4>

		<iframe src="http://snapwidget.com/in/?u=Y2FtaWxhcmVpc2JyfGlufDEwMHwzfDN8fG5vfDV8bm9uZXxvblN0YXJ0fHllc3xubw==&ve=101214" title="Instagram Widget" class="snapwidget-widget" allowTransparency="true" frameborder="0" scrolling="no" style="border:none; overflow:hidden; width:315px; height:315px"></iframe>
		
		<br/><br/>

		<?php /* ?>
		<a href="http://www.elo7.com.br/ladycandy" >
			<img src="./images/ladycandy.png" style="border:none; overflow:hidden; width:315px;" />
		</a>

		<br/><br/>

		<a href="http://camilareis.com.br/contato" >
			<img src="./images/anuncio.png" style="border:none; overflow:hidden; width:315px;" />
		</a>

		<?php */ ?>

	</div>
</div>



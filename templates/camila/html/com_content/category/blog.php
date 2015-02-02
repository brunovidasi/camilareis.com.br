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

JHtml::_('behavior.caption');
?>

<style>
	.item_fulltext{
	  height: 150px;
	}
</style>

<div class="span8 <?php echo $this->pageclass_sfx; ?>">

	<?php foreach($this->items as $item){ ?>

	<article class="page-item page-item__blog page-item__ ">

		<header class="item_header">
			<h4 class="item_title">
				<a href="<?php echo '/'.$item->category_route.'/'.$item->id.'-'.$item->alias; ?>">
					<?php echo $item->title; ?>
				</a> 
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
						list($data, $hora)	= explode(" ", $item->publish_up); 
						list($y, $m, $d)	= explode('-', $data);
						list($h, $i, $s) 	= explode(":", $hora);
					?>
					<time datetime="<?php echo $item->publish_up; ?>" class="item_published"> <?php echo $d.'/'.$m.'/'.$y.' | '. $h.':'.$i; ?></time>
				</dd>
			</dl>
		</div>
	
		<div class="item_fulltext">
			
			<!-- ARTIGO -->
			<?php
				$imagem = json_decode($item->images);
				$img = $imagem->image_intro;
				if(empty($img)) $img = "images/thumb.png";
			?>
			<img src="<?php echo $img; ?>" class="pull-left" style="margin-right:10px; width: 250px; height:250px;" />

			<p><?php echo substr(strip_tags($item->text), 0, 700) . ' ...'; ?></p>

			<a href="<?php echo '/'.$item->category_route.'/'.$item->id.'-'.$item->alias; ?>">
				<button class="btn validate btn-primary pull-right" style="background: #404040; padding: 14px; color: #fff; border-radius: 10px;" type="submit">
					Leia Mais
				</button>
			</a>

		</div>

			<br /><br /><br /><br /><br />

			<hr />
	</article>

	<div class="clear"></div>

	<?php } ?>

</div>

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
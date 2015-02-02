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
JHtml::_('behavior.caption');
$useDefList = ($params->get('show_modify_date') || $params->get('show_publish_date') || $params->get('show_create_date')
	|| $params->get('show_hits') || $params->get('show_category') || $params->get('show_parent_category') || $params->get('show_author'));

?>

	<?php

	//print_r($this->item);

	if($_POST){
		$email		= $_POST['email'];
		$nome		= $_POST['nome'];
		$assunto	= $_POST['assunto'];
		$mensagem	= $_POST['msg'];

		if (!$_POST['nome'] || !$_POST['email'] || !$_POST['msg'] || !$_POST['assunto']){
			echo '<script type="text/javascript">alert(\'Preencha todos os campos\');history.back(-1);</script>';
		} else {	
			if(PHP_OS == "Linux") $quebra_linha = "\n"; //Se for Linux
			elseif(PHP_OS == "WINNT") $quebra_linha = "\r\n"; // Se for Windows
			else die("Este script nao esta preparado para funcionar com o sistema operacional de seu servidor");
			
			$to = "camilareisbr@gmail.com";
			
			$headers = "MIME-Version: 1.1".$quebra_linha;
			$headers .= "Content-type: text/html; charset=utf-8 ".$quebra_linha;

			$headers .= "From: ".$to."".$quebra_linha;
			$headers .= "Return-Path: ".$to."".$quebra_linha;

			$headers .= "Reply-To: ".$nome." <".$email.">\r\n";


			$msg ='';
			$msg .= '<p><b>Formulário de Contato Camilareis.com.br</b></p><br />';
			$msg .= '<p><b>Nome:</b> '.$nome.'</p>';
			$msg .= '<p><b>Email:</b> '.$email.'</p>';
			$msg .= '<br /><b>Mensagem:</b><br /><p>'.$mensagem.'</p>';
			
			$envio = mail($to, $assunto, $msg, $headers);

			if($envio){
				echo '<script type="text/javascript">alert("Mensagem enviada com sucesso.")</script>';
			}else{
				echo '<script type="text/javascript">alert("Não foi possível enviar sua mensagem, tente mais tarde!")</script>';
			}
		}

	}
	?>

	<div class="page page-contact page-contact__">

		<div class="contact_misc visible visible-first">
			<h3 class="visible visible-first"><?php echo $this->item->title; ?></h3>
			<p><?php echo $this->item->text; ?></p>  
		</div>

	<div class="contact_form visible visible-first" >
		<form id="contact-form" action="" method="post" class="form-validate">
			<fieldset>
				<div class="clearfix"></div>
				<div class="row-fluid">
					<div class="span12">
					<div class="span4">
						<label id="jform_contact_name-lbl" for="jform_contact_name" class="hasTooltip required" title="" data-original-title="<strong>Nome</strong><br />Seu nome">
							Nome<span class="star">&nbsp;*</span>
						</label>

						<div class="controls">
							<input type="text" name="nome" id="jform_contact_name" value="" class="required" size="30" required="required" aria-required="true">
						</div>
					</div>
					</div>

					<div class="span12">
					<div class="span4">
						<label id="jform_contact_email-lbl" for="jform_contact_email" class="hasTooltip required" title="" data-original-title="<strong>E-mail</strong><br />E-mail para contato">
							E-mail<span class="star">&nbsp;*</span>
						</label>

						<div class="controls">
							<input type="email" name="email" class="validate-email required" id="jform_contact_email" value="" size="30" required="required" aria-required="true">
						</div>
					</div>
					</div>

					<div class="span12">
					<div class="span4">
						<label id="jform_contact_emailmsg-lbl" for="jform_contact_emailmsg" class="hasTooltip required" title="" data-original-title="<strong>Assunto</strong><br />Digite o assunto da sua mensagem.">
							Assunto<span class="star">&nbsp;*</span>
						</label>

						<div class="controls">
							<input type="text" name="assunto" id="jform_contact_emailmsg" value="" class="required" size="60" required="required" aria-required="true">
						</div>
					</div>
					</div>
				</div>

				<div class="row-fluid">
					<div class="span12">
					<div class="span12">
						<label id="jform_contact_message-lbl" for="jform_contact_message" class="hasTooltip required" title="" data-original-title="<strong>Mensagem</strong><br />Digite a sua mensagem aqui.">
							Mensagem<span class="star">&nbsp;*</span>
						</label>					

						<div class="controls">
							<textarea name="msg" id="jform_contact_message" cols="50" rows="10" class="required" required="required" aria-required="true"></textarea>
						</div>
						<div class="control-group">
							<div class="controls"></div>
						</div>
					</div>
					</div>
				</div>

				<div class="controls span12">
					<button class="btn validate btn-primary pull-left" style="background: #404040; padding: 14px; color: #fff; border-radius: 10px;" type="submit">Enviar</button>
								
					
				</div>
			</fieldset>
		</form>
	</div>

      
	</div>

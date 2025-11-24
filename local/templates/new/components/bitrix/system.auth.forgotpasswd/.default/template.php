<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>



<div class="edu_profile_wrap">
    <div class="edu_profile_form_wrap">
        <div class="form_group_title">
            Забыли пароль?
        </div>
        <div class="edu_profile_messages">
            <? ShowMessage($arParams["~AUTH_RESULT"]); ?>
        </div>   

        <form name="bform" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
            <?if (strlen($arResult["BACKURL"]) > 0):?>
                <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
            <?endif;?>
            <input type="hidden" name="AUTH_FORM" value="Y">
            <input type="hidden" name="TYPE" value="SEND_PWD">
            
            <div class="field_group">
                <div class="field_label hidden_small">
                </div>
                <div class="field_value">
                    <span class="small_font"><?=GetMessage("AUTH_FORGOT_PASSWORD_1")?></span>
                    <span class="small_font"><?=GetMessage("AUTH_GET_CHECK_STRING")?></span>
                </div>
            </div>    
            
            <div class="field_group">
                <div class="field_label"><?= GetMessage('AUTH_LOGIN') ?> </div>
                <div class="field_value">
                    <input type="text" name="USER_LOGIN"  value="<?=$arResult["LAST_LOGIN"]?>" class="bx-auth-input" maxlength="50" />
                </div>
            </div>    


            <div class="field_group">
                <div class="field_label">или <?= GetMessage('AUTH_EMAIL') ?> </div>
                <div class="field_value">
                    <input type="text" name="USER_EMAIL"  value="" class="bx-auth-input" maxlength="50" />
                </div>
            </div>    
            
            <?if ($arResult["USE_CAPTCHA"]):?>
                <div class="field_group">
                    <div class="field_label"><?= GetMessage('system_auth_captcha') ?><span class="starrequired">*</span></div>
                    <div class="field_value">
                        <div>
                            <input type="hidden" name="captcha_sid" value="<?echo $arResult["CAPTCHA_CODE"]?>" />
                            <img src="/bitrix/tools/captcha.php?captcha_sid=<?echo $arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
                        </div>    
                        <input class="bx-auth-input form-control" type="text" name="captcha_word" maxlength="50" value="" size="15" />
                    </div>
                </div>    
            <?endif;?>                
            

            <div class="field_group">
                <div class="field_label hidden_small">
                </div>
                <div class="field_value">
                    <input type="submit" class="btn btn-primary" name="send_account_info" value="<?=GetMessage("AUTH_SEND")?>" />
                </div>
            </div>    

            <div class="field_group">
                <div class="field_label hidden_small">
                </div>
                <div class="field_value">
                    <p class="auth_a"><a href="<?=$arResult["AUTH_AUTH_URL"]?>" rel="nofollow"><b><?=GetMessage("AUTH_AUTH")?></b></a></p>
                </div>
            </div>    
        </form>
        <script type="text/javascript">
        document.bform.USER_LOGIN.focus();
        </script>
    </div>
</div>


<?/*
<?
ShowMessage($arParams["~AUTH_RESULT"]);
?>

<form name="bform" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
<?
if (strlen($arResult["BACKURL"]) > 0)
{
?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
<?
}
?>
	<input type="hidden" name="AUTH_FORM" value="Y">
	<input type="hidden" name="TYPE" value="SEND_PWD">
	<p>
	<?=GetMessage("AUTH_FORGOT_PASSWORD_1")?>
	</p>

<table class="data-table bx-forgotpass-table">
	<thead>
		<tr> 
			<td colspan="2"><b><?=GetMessage("AUTH_GET_CHECK_STRING")?></b></td>
		</tr>
	</thead>
	<tbody>
		<tr>
			<td><?=GetMessage("AUTH_LOGIN")?></td>
			<td><input type="text" name="USER_LOGIN" maxlength="50" value="<?=$arResult["LAST_LOGIN"]?>" />&nbsp;<?=GetMessage("AUTH_OR")?>
			</td>
		</tr>
		<tr> 
			<td><?=GetMessage("AUTH_EMAIL")?></td>
			<td>
				<input type="text" name="USER_EMAIL" maxlength="255" />
			</td>
		</tr>
	<?if($arResult["USE_CAPTCHA"]):?>
		<tr>
			<td></td>
			<td>
				<input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
				<img src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
			</td>
		</tr>
		<tr>
			<td><?echo GetMessage("system_auth_captcha")?></td>
			<td><input type="text" name="captcha_word" maxlength="50" value="" /></td>
		</tr>
	<?endif?>
	</tbody>
	<tfoot>
		<tr> 
			<td colspan="2">
				<input type="submit" name="send_account_info" value="<?=GetMessage("AUTH_SEND")?>" />
			</td>
		</tr>
	</tfoot>
</table>
<p>
<a href="<?=$arResult["AUTH_AUTH_URL"]?>"><b><?=GetMessage("AUTH_AUTH")?></b></a>
</p> 
</form>
<script type="text/javascript">
document.bform.USER_LOGIN.focus();
</script>
*/?>
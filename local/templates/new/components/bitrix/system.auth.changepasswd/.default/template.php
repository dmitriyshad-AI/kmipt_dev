<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>





<div class="edu_profile_wrap">
    <div class="edu_profile_form_wrap">
        <div class="form_group_title">
            Восстановление пароля
        </div>
        <div class="edu_profile_messages">
            <? ShowMessage($arParams["~AUTH_RESULT"]); ?>
        </div>   

        <form method="post" action="<?=$arResult["AUTH_FORM"]?>" name="bform">
                <?if (strlen($arResult["BACKURL"]) > 0): ?>
                <input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
                <? endif ?>
                <input type="hidden" name="AUTH_FORM" value="Y">
                <input type="hidden" name="TYPE" value="CHANGE_PWD">
            
            <div class="field_group">
                <div class="field_label hidden_small">
                </div>
                <div class="field_value">
                    <span class="small_font"><?=GetMessage("AUTH_CHANGE_PASSWORD")?></span>
                </div>
            </div>    
            
            
            <div class="field_group">
                <div class="field_label"><?= GetMessage('AUTH_LOGIN') ?> <span class="starrequired">*</span> </div>
                <div class="field_value">
                    <input type="text" name="USER_LOGIN"  value="<?=$arResult["LAST_LOGIN"]?>" class="bx-auth-input" maxlength="50" />
                </div>
            </div>    

            <div class="field_group">
                <div class="field_label"><?= GetMessage('AUTH_CHECKWORD') ?> <span class="starrequired">*</span> </div>
                <div class="field_value">
                    <input type="text" name="USER_CHECKWORD"  value="<?=$arResult["USER_CHECKWORD"]?>" class="bx-auth-input" maxlength="50" />
                </div>
            </div>    
            
            <div class="field_group">
                <div class="field_label"><?= GetMessage('AUTH_NEW_PASSWORD_REQ') ?> <span class="starrequired">*</span> </div>
                <div class="field_value">
                    <input type="password" name="USER_PASSWORD"  value="<?=$arResult["USER_PASSWORD"]?>" class="bx-auth-input" maxlength="50" autocomplete="off" />
                    <?if($arResult["SECURE_AUTH"]):?>
                        <span class="bx-auth-secure" id="bx_auth_secure" title="<?echo GetMessage("AUTH_SECURE_NOTE")?>" style="display:none">
                                <div class="bx-auth-secure-icon"></div>
                        </span>
                        <noscript>
                        <span class="bx-auth-secure" title="<?echo GetMessage("AUTH_NONSECURE_NOTE")?>">
                                <div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
                        </span>
                        </noscript>
                        <script type="text/javascript">
                        document.getElementById('bx_auth_secure').style.display = 'inline-block';
                        </script>
                    <?endif?>
                </div>
            </div>    
                
            <div class="field_group">
                <div class="field_label"><?= GetMessage('AUTH_NEW_PASSWORD_CONFIRM') ?> <span class="starrequired">*</span> </div>
                <div class="field_value">
                    <input type="password" name="USER_CONFIRM_PASSWORD"  value="<?=$arResult["USER_CONFIRM_PASSWORD"]?>" class="bx-auth-input" maxlength="50" autocomplete="off" />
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
                    <input type="submit" class="btn btn-primary" name="change_pwd" value="<?=GetMessage("AUTH_CHANGE")?>" />
                </div>
            </div>    
                
            <div class="field_group">
                <div class="field_label hidden_small">
                </div>
                <div class="field_value">
                    <span>* - <?=GetMessage("AUTH_REQ")?></span><br>
                    <span class="small_font"><?echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"];?></span>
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
<div class="bx-auth">
<?
ShowMessage($arParams["~AUTH_RESULT"]);
?>
<form method="post" action="<?=$arResult["AUTH_FORM"]?>" name="bform">
	<?if (strlen($arResult["BACKURL"]) > 0): ?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
	<? endif ?>
	<input type="hidden" name="AUTH_FORM" value="Y">
	<input type="hidden" name="TYPE" value="CHANGE_PWD">
	<table class="data-table bx-changepass-table">
		<thead>
			<tr>
				<td colspan="2"><b><?=GetMessage("AUTH_CHANGE_PASSWORD")?></b></td>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td><span class="starrequired">*</span><?=GetMessage("AUTH_LOGIN")?></td>
				<td><input type="text" name="USER_LOGIN" maxlength="50" value="<?=$arResult["LAST_LOGIN"]?>" class="bx-auth-input" /></td>
			</tr>
			<tr>
				<td><span class="starrequired">*</span><?=GetMessage("AUTH_CHECKWORD")?></td>
				<td><input type="text" name="USER_CHECKWORD" maxlength="50" value="<?=$arResult["USER_CHECKWORD"]?>" class="bx-auth-input" /></td>
			</tr>
			<tr>
				<td><span class="starrequired">*</span><?=GetMessage("AUTH_NEW_PASSWORD_REQ")?></td>
				<td><input type="password" name="USER_PASSWORD" maxlength="50" value="<?=$arResult["USER_PASSWORD"]?>" class="bx-auth-input" autocomplete="off" />
<?if($arResult["SECURE_AUTH"]):?>
				<span class="bx-auth-secure" id="bx_auth_secure" title="<?echo GetMessage("AUTH_SECURE_NOTE")?>" style="display:none">
					<div class="bx-auth-secure-icon"></div>
				</span>
				<noscript>
				<span class="bx-auth-secure" title="<?echo GetMessage("AUTH_NONSECURE_NOTE")?>">
					<div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
				</span>
				</noscript>
<script type="text/javascript">
document.getElementById('bx_auth_secure').style.display = 'inline-block';
</script>
<?endif?>
				</td>
			</tr>
			<tr>
				<td><span class="starrequired">*</span><?=GetMessage("AUTH_NEW_PASSWORD_CONFIRM")?></td>
				<td><input type="password" name="USER_CONFIRM_PASSWORD" maxlength="50" value="<?=$arResult["USER_CONFIRM_PASSWORD"]?>" class="bx-auth-input" autocomplete="off" /></td>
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
				<td><span class="starrequired">*</span><?echo GetMessage("system_auth_captcha")?></td>
				<td><input type="text" name="captcha_word" maxlength="50" value="" /></td>
			</tr>
		<?endif?>
		</tbody>
		<tfoot>
			<tr>
				<td></td>
				<td><input type="submit" name="change_pwd" value="<?=GetMessage("AUTH_CHANGE")?>" /></td>
			</tr>
		</tfoot>
	</table>

<p><?echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"];?></p>
<p><span class="starrequired">*</span><?=GetMessage("AUTH_REQ")?></p>
<p>
<a href="<?=$arResult["AUTH_AUTH_URL"]?>"><b><?=GetMessage("AUTH_AUTH")?></b></a>
</p>

</form>

<script type="text/javascript">
document.bform.USER_LOGIN.focus();
</script>
</div>
 * 
 */ ?>
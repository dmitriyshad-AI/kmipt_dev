<?
/**
 * @global CMain $APPLICATION
 * @param array $arParams
 * @param array $arResult
 */
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true)
    die();
?>


<div class="edu_profile_wrap">

    
    <div class="edu_profile_form_wrap">
    
        
        <div class="form_group_title">
            Форма смены пароля:
        </div>

        <div class="edu_profile_messages">
            <? ShowError($arResult["strProfileError"]); ?>
            <?
            if ($arResult['DATA_SAVED'] == 'Y')
                ShowNote(GetMessage('PROFILE_DATA_SAVED'));
            ?>
        </div>    
        
        
        <form method="post" name="form1" action="<?= $arResult["FORM_TARGET"] ?>" enctype="multipart/form-data">
            <?= $arResult["BX_SESSION_CHECK"] ?>
            <input type="hidden" name="lang" value="<?= LANG ?>" />
            <input type="hidden" name="ID" value=<?= $arResult["ID"] ?> />


            <div class="field_group">
                <div class="field_label"><?= GetMessage('NEW_PASSWORD_REQ') ?></div>
                <div class="field_value">
                    <input type="password" name="NEW_PASSWORD" maxlength="50" value="" autocomplete="off" class="bx-auth-input" />
                </div>
            </div>    

            <div class="field_group">
                <div class="field_label"><?= GetMessage('NEW_PASSWORD_CONFIRM') ?></div>
                <div class="field_value">
                    <input type="password" name="NEW_PASSWORD_CONFIRM" maxlength="50" value="" autocomplete="off" />
                </div>
            </div>    

            
            <div class="field_group">
                <div class="field_label">
                    <p><? echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"]; ?></p>                    
                </div>
                <div class="field_value">
                    <input type="submit" name="save" value="<?=GetMessage("MAIN_SAVE");?>" />
                </div>
            </div>    
        </form>
    
        
        
        <div class="form_group_title">
            Регистрационные данные
            <span>Возможен только просмотр (для исправления обратитесь к администратору)</span>
        </div>
        
        <div class="field_group">
            <div class="field_label"><?= GetMessage('NAME') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["NAME"] ?>
                <?/*<input type="text" name="NAME" maxlength="50" value="<?= $arResult["arUser"]["NAME"] ?>" readonly=""/>*/?>
            </div>
        </div>    
        <div class="field_group">
            <div class="field_label"><?= GetMessage('LAST_NAME') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["LAST_NAME"] ?>
                <?/*<input type="text" name="LAST_NAME" maxlength="50" value="<?= $arResult["arUser"]["LAST_NAME"] ?>" /> */?>
            </div>
        </div>    
        
        <div class="field_group">
            <div class="field_label"><?= GetMessage('SECOND_NAME') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["SECOND_NAME"] ?>
                <?/*<input type="text" name="SECOND_NAME" maxlength="50" value="<?= $arResult["arUser"]["SECOND_NAME"] ?>" /> */?>
            </div>
        </div>    
        <div class="field_group">
            <div class="field_label"><?= GetMessage('EMAIL') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["EMAIL"] ?>
                <?/*<input type="text" name="EMAIL" maxlength="50" value="<? echo $arResult["arUser"]["EMAIL"] ?>" /> */ ?>
            </div>
        </div>    
        <div class="field_group">
            <div class="field_label"><?= GetMessage('LOGIN') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["EMAIL"] ?>
                <?/*<input type="text" name="LOGIN" maxlength="50" value="<? echo $arResult["arUser"]["LOGIN"] ?>" /> */ ?>
            </div>
        </div>    
        <div class="field_group">
            <div class="field_label"><?= GetMessage('USER_PHONE') ?></div>
            <div class="field_value">
                <?= $arResult["arUser"]["PERSONAL_PHONE"] ?>
            </div>
        </div>    
        
        <?/*
        <div class="field_group">
            <div class="field_label"></div>
            <div class="field_value">
                <input type="" name="" value="">
            </div>
        </div>    
        <div class="field_group">
            <div class="field_label"></div>
            <div class="field_value">
                <input type="" name="" value="">
            </div>
        </div>    
        */?>
        
    </div>
    
</div>
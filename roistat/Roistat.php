<?php
/**
 * Created by PhpStorm.
 * User: borz
 * Date: 25/04/2019
 * Time: 13:41
 */
class Roistat {

    const ROISTAT_KEY  = 'ODBiMzI4YWE5ZjExNjdmYTQzZmU5NTA3ODE0ZjgzMmE6MjAwNTI5';
    const ROISTAT_HOST = 'https://cloud.roistat.com/api/proxy/1.0/leads/add?';
    const WEBHOOK_HOST = '';

    const WRITE_LOG = false;

    public static function init()
    {
        AddEventHandler("sale", "OnOrderAdd", array('Roistat', "cart"));
//        AddEventHandler('form','onBeforeResultAdd', array('Roistat', "webforms"));
        AddEventHandler('form','onAfterResultAdd', array('Roistat', "webformsAfterAdd"));
        AddEventHandler( "iblock", "OnAfterIBlockElementAdd", array('Roistat', "infoblock"));
    }
    /**
     * Событие корзины
     * @param $ID
     * @param $arFields
     */
    public function cart($ID, $arFields)
    {
        if (self::WRITE_LOG) {
            file_put_contents(__DIR__ . '/cart.log', date("Y-m-d H:i:s") . '=============' . PHP_EOL, FILE_APPEND);
            file_put_contents(__DIR__ . '/cart.log', 'ID: ' . PHP_EOL . print_r($ID, true), FILE_APPEND);
            file_put_contents(__DIR__ . '/cart.log', 'arFields: ' . PHP_EOL . print_r($arFields, true), FILE_APPEND);
        }

        $comment = '';
        if( isset($_REQUEST['ONE_CLICK_BUY']) ) {
            $data       = $_REQUEST['ONE_CLICK_BUY'];
            $name       = $data['FIO'];
            $phone      = $data['PHONE'];
            $email      = $data['EMAIL'];
            $comment    = $data['COMMENT'];
            $formname   = 'Купить в 1 клик';
        } else {
            $name       = $arFields['PROFILE_NAME'];
            $phone      = $arFields['ORDER_PROP']['3'];
            $email      = $arFields['USER_EMAIL'];
            $comment    = "Введите город или населённый пункт: " .  $arFields['ORDER_PROP']['5'] . PHP_EOL;
            $comment    .= "Индекс: " .$arFields['DELIVERY_LOCATION_ZIP']. PHP_EOL;
            $formname   = 'Заказ из корзины';
        }

        $orders = [];

        $comment .= PHP_EOL;

        if( is_array($arFields['BASKET_ITEMS']) ) {

            foreach ($arFields['BASKET_ITEMS'] as $key => $item) {

                // $prop = CIBlockElement::GetByID($item['PRODUCT_ID'])->GetNextElement()->GetProperties();
                // $codeProduct = $prop['CODE_1C']['VALUE'];

                $qty    = (int) $item['QUANTITY'];
                $price  = $item['PRICE'];
                $order = [
                    'id'          => $item['PRODUCT_ID'],
                    'name'        => $item['NAME'],
                    'price'       => $price,
                    'qty'         => $qty,
                    'tPrice'      => $item['PRICE'] * $qty,
                    'productCode' => !empty($codeProduct) ? $codeProduct : null,
                ];

                $comment .= $item['NAME'] . ' кол.во: '. $qty . ' цена: '. $price . '; '. PHP_EOL;
                $orders[] = $order;
            }

        }

        return self::createLead([
            'name'      => $name,
            'phone'     => $phone,
            'email'     => $email,
            'comment'   => $comment,
            'fields'    => [
//                'orders'    => json_encode($orders),
                'price'     => $arFields['PRICE'],
                'order_id'  => $ID,
            ]
        ], false);
    }
    /**
     * Событие по формам
     * @param $WEB_FORM_ID
     * @param $arFields
     * @param $arrVALUES
     */
      public static function webformsAfterAdd($WEB_FORM_ID, $result_id)
      {
          if(! CModule::IncludeModule("form")){
              return false;
          }

          $arrAnswers = $arrAnswersVarname = $arrColumns = [];
          CForm::GetResultAnswerArray($WEB_FORM_ID, $arrColumns,
              $arrAnswers,
              $arrAnswersVarname,
              array("RESULT_ID" => $result_id));

          if (self::WRITE_LOG) {
              file_put_contents(__DIR__ . '/webformsAfterAdd.log', date("Y-m-d H:i:s"). '=============' . PHP_EOL, FILE_APPEND);
              file_put_contents(__DIR__ . '/webformsAfterAdd.log', 'arrAnswers: '. PHP_EOL . print_r($arrAnswers, true), FILE_APPEND);
              file_put_contents(__DIR__ . '/webformsAfterAdd.log', 'arrAnswersVarname: '. PHP_EOL . print_r($arrAnswersVarname, true), FILE_APPEND);
              file_put_contents(__DIR__ . '/webformsAfterAdd.log', 'arrColumns: '. PHP_EOL . print_r($arrColumns, true), FILE_APPEND);
          }

          $arrAnswers = current($arrAnswers);
          $leadFields = [];
          foreach ($arrAnswers as $answers) {
              $answer = current($answers);
              $fieldKey = $answer['FIELD_ID'];
              $fieldTitle = trim($answer['TITLE']);
              $fieldType = $answer['FIELD_TYPE'];
              if ($fieldType == 'checkbox') {
                  $fieldValue = implode(', ', array_column($answers, 'ANSWER_TEXT'));
              } else {
                  $fieldValue = implode(', ', array_column($answers, 'USER_TEXT'));
              }

              if (empty($fieldValue)) {
                  continue;
              }

              $leadFields[$fieldKey]['title'] = mb_convert_encoding($fieldTitle, "utf-8", "windows-1251");
              $leadFields[$fieldKey]['value'] = mb_convert_encoding($fieldValue, "utf-8", "windows-1251");
          }

          $roistatParam = [];
          $rsForm = CForm::GetByID($WEB_FORM_ID);
          $arForm = $rsForm->Fetch();
          $roistatParam['title'] = $arForm['NAME'];

          $nameFieldKeys = ['Имя', 'Ваше имя'];
          $phoneFieldKeys = ['Телефон', 'Ваш телефон'];
          $emailFieldKeys = ['Email', 'E-mail', 'Ваш e-mail'];

          foreach ($leadFields as $field) {
              if (in_array($field['title'], $nameFieldKeys)) {
                  $roistatParam['name'] .= $field['value'];
                  continue;
              }

              if (in_array($field['title'], $phoneFieldKeys)) {
                  $roistatParam['phone'] = $field['value'];
                  continue;
              }

              if (in_array($field['title'], $emailFieldKeys)) {
                  $roistatParam['email'] = $field['value'];
                  continue;
              }
              $roistatParam['comment'] .= "$field[title]: $field[value]" . PHP_EOL;
          }

          return self::createLead($roistatParam, false);

      }
    /**
     * @param int $id
     * @param $params
     * @return bool|string
     */
    public static function createLead($data, $skip = false)
    {
        if (empty($data['phone']) && empty($data['email'])) {
            return false;
        }
        $defaultValues = array(
            'Посадочная страница' => '{landingPage}',
            'Источник (Маркер)' => '{source}',
            '{utmSource} - Рекламная система' => '{utmSource}',
            '{utmMedium} - Тип трафика' => '{utmMedium}',
            '{utmCampaign} - Рекламная кампания' => '{utmCampaign}',
            '{utmTerm} - Ключевое слово' => '{utmTerm}',
            '{utmContent} - Объявление' => '{utmContent}',
            'Город' => '{city}',
        );

        $data['fields'] = array_key_exists('fields', $data) ? ($data['fields'] + $defaultValues) : $defaultValues;

        $roistatData = array(
            'roistat' => isset($_COOKIE['roistat_visit']) ? $_COOKIE['roistat_visit'] : 'nocookie',
            'key'     => self::ROISTAT_KEY,
            'title'   => isset($data['title']) ? $data['title']: 'Новая заявка с сайта',
            'comment' => isset($data['comment']) ? $data['comment']: '',
            'name'    => isset($data['name']) ? $data['name']: '',
            'email'   => isset($data['email']) ? $data['email']: '',
            'phone'   => isset($data['phone']) ? $data['phone']: '',
            'is_skip_sending' => $skip,
            'fields'  => isset($data['fields']) ? $data['fields']: array(),
        );
//        self::curl_get_contents("https://cloud.roistat.com/api/proxy/1.0/leads/add?" . http_build_query($roistatData, '', '&'));
        file_get_contents("https://cloud.roistat.com/api/proxy/1.0/leads/add?" . http_build_query($roistatData));

    }
    /**
     * Отправка формы по Curl
     * @param $url
     * @param $roistatData
     * @param $httpBuild
     * @return mixed
     */
    private static function curl_get_contents($url)
    {
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        $data = curl_exec($curl);
        curl_close($curl);
        return $data;
    }

    public function infoblock($arFields)
    {
//        if (self::WRITE_LOG) {
//            file_put_contents(__DIR__ . '/infoblock.log', date("Y-m-d H:i:s") . '=============' . PHP_EOL, FILE_APPEND);
//            file_put_contents(__DIR__ . '/infoblock.log', 'request: ' . PHP_EOL . print_r($_REQUEST, true), FILE_APPEND);
//            file_put_contents(__DIR__ . '/infoblock.log', 'arFields: ' . PHP_EOL . print_r($arFields, true), FILE_APPEND);
//        }
//        return self::createLead([
//            'name' => isset($_REQUEST['FIO']) ? $_REQUEST['FIO'] : '',
//            'phone' => isset($_REQUEST['PHONE']) ? $_REQUEST['PHONE'] : '',
//            'email' => isset($_REQUEST['EMAIL']) ? $_REQUEST['EMAIL'] : '',
//        ], false);
        
    }
    public function webforms($WEB_FORM_ID, &$arFields, &$arrVALUES)
    {
        /*if (self::WRITE_LOG) {
            file_put_contents(__DIR__ . '/webforms.log', date("Y-m-d H:i:s"). '=============' . PHP_EOL, FILE_APPEND);
            file_put_contents(__DIR__ . '/webforms.log', 'WEB_FORM_ID: '. PHP_EOL . print_r($WEB_FORM_ID, true), FILE_APPEND);
            file_put_contents(__DIR__ . '/webforms.log', 'arFields: '. PHP_EOL . print_r($arFields, true), FILE_APPEND);
            file_put_contents(__DIR__ . '/webforms.log', 'arrVALUES: '. PHP_EOL . print_r($arrVALUES, true), FILE_APPEND);
        }

        if( empty($WEB_FORM_ID) ) return false;

        $name       = null;
        $phone      = null;
        $email      = null;
        $comment    = null;
        $formname   = 'Новая заявка с сайта';

        switch ($WEB_FORM_ID) {
            case 1:
                $formname   = "Заказать звонок";
//                $name       = $arrVALUES['form_text_7'];
                $phone      = $arrVALUES['form_text_1'];
//                $email      = $arrVALUES['form_email_9'];
                $comment    = "Вопрос по продукту: {$arrVALUES['form_hidden_11']}\r\n";
                $comment   .= "{$arrVALUES['form_textarea_10']}\r\n\r\nСсылка на товар: {$_SERVER['HTTP_REFERER']}";
                break;
            case 5:
                $formname   = "Заказать месяц бесплатного тестирования";
                $name       = $arrVALUES['form_text_19'];
                $phone      = $arrVALUES['form_text_20'];
                $email      = $arrVALUES['form_email_18'];
                $comment    = "Компания: {$arrVALUES['form_text_21']}". PHP_EOL;
                $comment   .= "Комментарий: {$arrVALUES['form_textarea_22']}";
                break;
        }

        return self::createLead([
            'title'      => $formname,
            'name'      => $name,
            'phone'     => $phone,
            'email'     => $email,
            'comment'   => $comment,
            'fields' => [
                //            'formname'  => $formname
            ]

        ]);*/
    }


}
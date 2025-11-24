<?php
use Bitrix\Highloadblock as HL;
use Bitrix\Main\Entity;

if (!function_exists('get_highload_rows')) {
	function get_highload_rows(int $hgIblockId, array $select = ['*'], ?int $limit = null, array $filter = [], ?string $key = null, array $sort = ['UF_SORT' => 'ASC']) : array
	{
		$result = [];
		if (CModule::IncludeModule('highloadblock')) {
			$hlblock = HL\HighloadBlockTable::getById($hgIblockId)->fetch();
			if (empty($hlblock)) {
				return $result;
			}
			$entity = HL\HighloadBlockTable::compileEntity($hlblock);
			if (empty($entity)) {
				return $result;
			}
			$entity_data_class = $entity->getDataClass();
			if (empty($entity_data_class)) {
				return $result;
			}
			$params = array(
				'select' => $select,
				'filter' => $filter,
				'order' => $sort
			);
			if( $limit && $limit > 0 ) {
				$params['limit'] = $limit;
			}
			$rsData = $entity_data_class::getList($params);
			if (empty($rsData)) {
				return $result;
			}
			$rsData = new CDBResult($rsData);
			if (empty($rsData)) {
				return $result;
			}
			while ($arRes = $rsData->Fetch()) {
				is_null($key) || !array_key_exists($key, $arRes) ? $result[] = $arRes : $result[$arRes[$key]] = $arRes;
			}
			unset($hlbl, $hlblock, $entity, $entity_data_class, $rsData);
		}
		return $result;
	}
}

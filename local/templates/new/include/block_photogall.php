		<div class="block-white gallery ss_scroll">
			<div class="content">
				<div class="block-title">
					<h2>Фотогалерея</h2>
					<div class="line">
						<span></span>
					</div>
					<a href="/fotogalereya/">Все фото</a>
				</div>
				<div class="block-content">
					<div class="gallery-list">

<?
CModule::IncludeModule("iblock");
// $arFilter = Array('IBLOCK_ID'=>16,"SECTION_ID"=>65,'PROPERTY_PUBLIC_ELEMENT'=>'Y');
$arFilter = Array('IBLOCK_ID'=>7,'PROPERTY_PUBLIC_ELEMENT'=>'Y','ACTIVE'=>'Y');
$res = CIBlockElement::GetList(Array('SORT'=>'ASC'), $arFilter,false,false,array('NAME','DETAIL_PICTURE','PROPERTY_REAL_PICTURE'));
$i=0;
while($ob = $res->GetNext())
{
if($i>5) continue;
$img_resize=CFile::ResizeImageGet($ob['PROPERTY_REAL_PICTURE_VALUE'], array('width' => 260, 'height' => 246),BX_RESIZE_IMAGE_EXACT, true,Array("name" => "sharpen", "precision" => 15));

	//var_dump($ob);
	?>
<div class="item">
							<a href="/fotogalereya/"></a>
							<img src="<?=$img_resize['src']?>" alt="">
							<span><?=$ob['NAME']?></span>
				</div>
<?
$i++;
}

/*
?>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery1.png" alt="">
							<span><?=$ob['NAME']?></span>
						</div>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery2.png" alt="">
							<span>СЕМИНАР 2016 ГОД</span>
						</div>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery3.png" alt="">
							<span>КОНФЕРЕНЦИЯ ПО ДМ</span>
						</div>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery4.png" alt="">
							<span>ВЫДАЧА ДИПЛОМОВ 2017</span>
						</div>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery5.png" alt="">
							<span>СЕМИНАР 2016 ГОД</span>
						</div>
						<div class="item">
							<a href="#"></a>
							<img src="<?=SITE_TEMPLATE_PATH?>/img/gallery3.png" alt="">
							<span>КОНФЕРЕНЦИЯ ПО ДМ</span>
						</div>

<?*/?>
					</div>
				</div>
			</div>
		</div>
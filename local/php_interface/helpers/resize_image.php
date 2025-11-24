<?if( !function_exists('resize_image') ) {
	function resize_image(int $image_ID, int $width, int $height, ?bool $crop = false) : array {
		
		$resize_image = CFile::ResizeImageGet($image_ID, ['width' => $width, 'height' => $height], ($crop ? BX_RESIZE_IMAGE_EXACT : BX_RESIZE_IMAGE_PROPORTIONAL), true);
		
		if( $image_ID < 0 || $width < 0 || $height < 0 ) {
			return false;
		}
		
		if( $resize_image['width'] > $width || $resize_image['height'] > $height ) {
			unlink($_SERVER['DOCUMENT_ROOT'] . $resize_image['src']);
			
			$resize_image = resize_image($image_ID, $width, $height, $crop);
		}
		
		return [
			'ID' => $image_ID,
			'SRC' => $resize_image['src'],
			'WIDTH' => $resize_image['width'],
			'HEIGHT' => $resize_image['height']
		];
	}
}
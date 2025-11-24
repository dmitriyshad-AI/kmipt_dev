$(document).ready(function(){
    $('.btn_modal_curs').on('click', function(){
            $('#curs_modal').arcticmodal();
    });
    
    $('.btn_to_cart').on('click', function(){
        //alert('Функционал в процессе разработки. Пока что вы можете только записаться на курс.');
        //$('.btn_modal_curs').click();
        
        var course_id = $(this).data('course_id'),
            variant = $(this).data('variant');
            
        var course_name = $(this).closest('.content').find('h1').text();
        
        console.log(course_id, variant, course_name);
        
        $.ajax({
            url: '/local/ajax/ajax.php' ,
            type: 'post',
            dataType: 'json',
            data: {action: 'add_to_cart', course_id: course_id, variant: variant },
            success: function (data) {
                console.log(data);
                if (data.IS_OK == 'Y') {
                    //alert('Вы успешно добавили курс в корзину');
                    //показать окно с добавленным товаром и кнопки: продолжить или перейти в корзину.
                    $('#buy_modal_course_name').text(course_name);
                    
                    $('#buy_modal').arcticmodal();
                    
                } else {
                    alert('ошибка: ' + data.msg);
                }
            },
            error: function () {
                alert('send_ajax error');
            },
            complete: function () {
                //$this.hideLoader();
            }
        });        
        
        return false;
    });
});
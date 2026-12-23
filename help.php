 <!-- Header-->
 <header class="bg-dark py-5" id="main-header">
    <div class="container h-100 d-flex align-items-end justify-content-center w-100">
        <div class="text-center text-white w-100">
            <h1 class="display-4 fw-bolder mx-5"><?php echo $_settings->info('name') ?></h1>
            <div class="col-auto mt-2">
            </div>
        </div>
    </div>
</header>

<p class="fs-3">วิธีการสั่งซื้อ</p>
</div>
        <div class="wrapper">
        <br><img  class="img-qrcodem" src="img/ช่วยเหลือ1.jpg" alt=""style="width: 1000px;>
        <br>
        <br>
        <br>
        <div class="button-container">
        </div>
        <div class="wrapper">
        <br><img  class="img-qrcodem" src="img/ช่วยเหลือ2.jpg" alt=""style="width: 1000px;>
        <div class="button-container">
        </div>
     
        <div class="wrapper">
        <br><img  class="img-qrcodem" src="img/ช่วยเหลือ3.jpg" alt=""style="width: 1000px;>
        <br>
        <br>
        <br>
        <div class="button-container">
        </div>
        <br><img  class="img-qrcodem" src="img/ช่วยเหลือ4.jpg" alt=""style="width: 1000px;>
        <div class="button-container">
        </div>
<br>
<br>
<br>
<p class="text-center">ต้องการความช่วยเหลือเพิ่มเติม?</p>
<h1>---------------------------------------------------------------------------------------------------------------<h1>
  <img src="img/footer.jpg" class="img-fluid" alt="...">
  
  <script>
    $(function(){
        $('#search').on('input',function(){
            var _search = $(this).val().toLowerCase().trim()
            $('#service_list .item').each(function(){
                var _text = $(this).text().toLowerCase().trim()
                    _text = _text.replace(/\s+/g,' ')
                    console.log(_text)
                if((_text).includes(_search) == true){
                    $(this).toggle(true)
                }else{
                    $(this).toggle(false)
                }
            })
            if( $('#service_list .item:visible').length > 0){
                $('#noResult').hide('slow')
            }else{
                $('#noResult').show('slow')
            }
        })
        $('#service_list .item').hover(function(){
            $(this).find('.callout').addClass('shadow')
        })
        $('#service_list .view_service').click(function(){
            uni_modal("Service Details","view_service.php?id="+$(this).attr('data-id'),'mid-large')
        })
        $('#send_request').click(function(){
            uni_modal("Fill the Service Request Form","send_request.php",'large')
        })

    })
    $(document).scroll(function() { 
        $('#topNavBar').removeClass('bg-transparent navbar-dark bg-primary')
        if($(window).scrollTop() === 0) {
           $('#topNavBar').addClass('navbar-dark bg-transparent')
        }else{
           $('#topNavBar').addClass('navbar-dark bg-primary')
        }
    });
    $(function(){
        $(document).trigger('scroll')
    })
</script>
</body>
</html>
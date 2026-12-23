<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT p.*, b.name as brand,c.category from `product_list` p inner join brand_list b on p.brand_id = b.id inner join categories c on p.category_id = c.id where p.id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=stripslashes($v);
        }
        $stocks = $conn->query("SELECT SUM(quantity) FROM stock_list where product_id = '$id'")->fetch_array()[0];
        $out = $conn->query("SELECT SUM(quantity) FROM order_items where product_id = '{$id}' and order_id in (SELECT id FROM order_list where `status` != 5) ")->fetch_array()[0];
        $stocks = $stocks > 0 ? $stocks : 0;
        $out = $out > 0 ? $out : 0;
        $available = $stocks - $out;
    }else{
    echo "<script> alert('Unkown Product ID!'); location.replace('./?page=products');</script>";

    }
}else{
    echo "<script> alert('Product ID is required!'); location.replace('./?page=products');</script>";
}
?>
<style>
    .product-img{
        width:20em;
        height:17em;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="content py-5 mt-3">
    <div class="container">
        <div class="card card-outline rounded-0 card-primary shadow">
            <div class="card-header">
                <h4 class="card-title">Product Details</h4>
                <div class="card-tools">
                    <a class="btn btn-default border btn-sm btn-flat" href="javascript:void(0)" id="add_to_cart"><i class="fa fa-cart-plus"></i> Add to Cart</a>
                </div>
            </div>
            <div class="card-body">
                <div class="container">
                <div class="row">


                                        <div id="productCarousel" class="carousel slide" data-ride="carousel">
                            <!-- Indicators -->
                            <ol class="carousel-indicators">
                                <li data-target="#productCarousel" data-slide-to="0" class="active"></li>
                                <li data-target="#productCarousel" data-slide-to="1"></li>
                                <li data-target="#productCarousel" data-slide-to="2"></li>
                            </ol>

                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="<?= validate_image(isset($image_path) ? $image_path : "") ?>" alt="Product Image <?= isset($name) ? $name : "" ?>" class="d-block w-100 img-thumbnail product-img">
                                </div>
                                <div class="carousel-item">
                                    <img src="<?= validate_image(isset($image_path2) ? $image_path2 : "") ?>" alt="Product Image <?= isset($name) ? $name : "" ?>" class="d-block w-100 img-thumbnail product-img">
                                </div>
                                <div class="carousel-item">
                                    <img src="<?= validate_image(isset($image_path3) ? $image_path3 : "") ?>" alt="Product Image <?= isset($name) ? $name : "" ?>" class="d-block w-100 img-thumbnail product-img">
                                </div>
                            </div>

                            <!-- Controls -->
                            <a class="carousel-control-prev" href="#productCarousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#productCarousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                        
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <small class="mx-2 text-muted">Brand Name</small>
                            <div class="pl-4"><?= isset($brand) ? $brand : '' ?></div>
                        </div>
                        <div class="col-md-6">
                            <small class="mx-2 text-muted">Category</small>
                            <div class="pl-4"><?= isset($category) ? $category : '' ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <small class="mx-2 text-muted">Compatible Models</small>
                            <div class="pl-4"><?= isset($models) ? $models : '' ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <small class="mx-2 text-muted">Name</small>
                            <div class="pl-4"><?= isset($name) ? $name : '' ?></div>
                        </div>
                        <div class="col-md-6">
                            <small class="mx-2 text-muted">Price</small>
                            <div class="pl-4"><?= isset($price) ? number_format($price,2) : '' ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <small class="mx-2 text-muted">Available Stocks</small>
                            <div class="pl-4"><?= isset($available) ? number_format($available) : '' ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <small class="mx-2 text-muted">Description</small>
                            <div class="pl-4"><?= isset($description) ? html_entity_decode($description) : '' ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <small class="mx-2 text-muted">Status</small>
                            <div class="pl-4">
                                <?php if(isset($status)): ?>
                                <?php if($status == 1): ?>
                                    <span class="badge badge-success px-3 rounded-pill">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-danger px-3 rounded-pill">Inactive</span>
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row row-cols-sm-1 row-cols-md-2 row-cols-xl-4">
            <?php 
                $products = $conn->query("SELECT p.*,b.name as brand, c.category FROM `product_list` p inner join brand_list b on p.brand_id = b.id inner join `categories` c on p.category_id = c.id where p.delete_flag = 0 and p.status = 1 order by RAND() limit 4");
                while($row= $products->fetch_assoc()):
            ?>
                <a class="col px-1 py-2 text-decoration-none text-dark product-item" href ="./?p=products/view_product&id=<?= $row['id'] ?>">
                    <div class="card rounded-0 shadow">
                        <div class="product-img-holder overflow-hidden position-relative">
                            <img src="<?= validate_image($row['image_path']) ?>" alt="Product Image" class="img-top"/>
                            <span class="position-absolute price-tag rounded-pill bg-gradient-primary text-light px-3">
                                <i class="fa fa-tags"></i> <b><?= number_format($row['price'],2) ?></b>
                            </span>
                        </div>
                        <div class="card-body border-top">
                            <h4 class="card-title my-0"><b><?= $row['name'] ?></b></h4><br>
                            <small class="text-muted"><?= $row['brand'] ?></small><br>
                            <small class="text-muted"><?= $row['category'] ?></small>
                            <p class="m-0 truncate-5"><?= strip_tags(html_entity_decode($row['description'])) ?></p>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<script>
    $(function(){
        $('#add_to_cart').click(function(){
            if("<?= $_settings->userdata('id') > 0 && $_settings->userdata('login_type') == 2 ?>" == 1){
                if('<?= $available > 0 ?>' == 1){
                    start_loader()
                    $.ajax({
                        url:_base_url_+"classes/Master.php?f=save_to_cart",
                        method:'POST',
                        data:{product_id: '<?= isset($id) ? $id : "" ?>',quantity:1},
                        dataType:'json',
                        error:err=>{
                            console.error(err)
                            alert_toast("An error occured","error")
                            end_loader();
                        },
                        success:function(resp){
                            if(resp.status =='success'){
                                update_cart_count(resp.cart_count);
                                alert_toast(" Product has been added to cart.",'success')
                            }else if(!!resp.msg){
                                alert_toast(resp.msg,'error')
                            }else{
                                alert_toast("An error occured","error")
                            }
                            end_loader();
                        }
                    })
                }
            }else{
                alert_toast(" Please Login First!",'warning')
            }
        })
    })
</script>


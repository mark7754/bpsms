<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<style>
    .img-logo{
        width:3em;
        height: 3em;
        object-fit:scale-down;
        object-position:center center;
    }
</style>
<div class="card card-outline card-primary">
	<div class="card-header">
		<h3 class="card-title">List of Brands</h3>
		
	</div>
	<div class="card-body">
		<div class="container-fluid">
        <div class="container-fluid">
			<table class="table table-bordered table-stripped">
				<colgroup>
					<col width="15%">
					<col width="20%">
					<col width="15%">
					<col width="20%">
					<col width="15%">
					<col width="15%">
				</colgroup>
				<thead>
					<tr>
						<th>#</th>
						<th>Date Created</th>
						<th>file_name</th>
						<th>id</th>
						
					</tr>
				</thead>
				
				<tbody>
					<?php 
					$i = 1;
						$qry = $conn->query("SELECT * from `images` where delete_flag= 0 order by `file_name` asc ");
						while($row = $qry->fetch_assoc()):
					?>
				
						<tr>
							<td class="text-center"><?php echo $i++; ?></td>
							<td><?php echo date("Y-m-d H:i",strtotime($row['date_created'])) ?></td>
							<td><?php echo $row['file_name'] ?></td>
							<td><?php echo $row['id'] ?></td>
							
							
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('.delete_data').click(function(){
			_conf("Are you sure to delete this brand permanently?","delete_brand",[$(this).attr('data-id')])
		})
        $('#create_new').click(function(){
            uni_modal("Add New Brand","maintenance/manage_brand.php","mid-large")
        })
        $('.edit_data').click(function(){
            uni_modal("Add New Brand","maintenance/manage_brand.php?id="+$(this).attr('data-id'),"mid-large")
        })
        $('.table th, .table td').addClass("align-middle px-2 py-1")
		$('.table').dataTable();
	})
	function delete_brand($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_brand",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("An error occured.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("An error occured.",'error');
					end_loader();
				}
			}
		})
	}
</script>
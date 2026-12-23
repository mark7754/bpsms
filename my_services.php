<div class="content py-5 mt-3">
    <div class="container">
        <h3 class="font-weight-bold">My Service Requests</h3>
        <hr>
        <div class="card card-outline card-dark shadow rounded-0">
            <div class="card-body">
                <div class="container-fluid">
                    <table class="table table-striped table-bordered table-hover">
                        <colgroup>
                            <col width="5%">
                            <col width="20%">
                            <col width="25%">
                            <col width="20%">
                            <col width="15%">
                            <col width="15%">
                            <col width="15%">
                            <col width="15%">
                        </colgroup>
                        <thead class="bg-gradient-dark text-light">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">Date Requested</th>
                                <th class="text-center">Mechanic</th>
                                <th class="text-center">Service Type</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Service Date</th>
                                <th class="text-center">Service Time</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            $mechanic = $conn->query("SELECT * FROM mechanics_list WHERE id IN (SELECT mechanic_id FROM `service_requests` WHERE client_id = '{$_settings->userdata('id')}')");
                            $mechanic_arr = array_column($mechanic->fetch_all(MYSQLI_ASSOC), 'name', 'id');
                            $orders = $conn->query("SELECT * FROM `service_requests` WHERE client_id = '{$_settings->userdata('id')}' ORDER BY unix_timestamp(date_created) DESC");
                            while ($row = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center"><?= $i++ ?></td>
                                    <td><?= date("Y-m-d H:i", strtotime($row['date_created'])) ?></td>
                                    <td><p class="truncate-1 m-0"><?= isset($mechanic_arr[$row['mechanic_id']]) ? $mechanic_arr[$row['mechanic_id']] : "N/A" ?></p></td>
                                    <td><?= htmlspecialchars($row['service_type']) ?></td>
                                    <td class="text-center">
                                        <?php if ($row['status'] == 1): ?>
                                            <span class="badge badge-primary rounded-pill px-3">Confirmed</span>
                                        <?php elseif ($row['status'] == 2): ?>
                                            <span class="badge badge-warning rounded-pill px-3">In Progress</span>
                                        <?php elseif ($row['status'] == 3): ?>
                                            <span class="badge badge-success rounded-pill px-3">Done</span>
                                        <?php elseif ($row['status'] == 4): ?>
                                            <span class="badge badge-danger rounded-pill px-3">Cancelled</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary rounded-pill px-3">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= date("Y-m-d", strtotime($row['service_date'])) ?></td>
                                    <td class="text-center"><?= date("H:i", strtotime($row['service_time'])) ?></td>
                                    <td class="text-center">
                                        <button class="btn btn-flat btn-sm btn-info border view_data" type="button" data-id="<?= $row['id'] ?>"><i class="fa fa-eye"></i> View</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function(){
        $('.view_data').click(function(){
            uni_modal("Service Request Details", "view_request.php?id=" + $(this).attr('data-id'), "mid-large")
        })

        $('.table th, .table td').addClass("align-middle px-2 py-1");
        $('.table').dataTable({
            "order": [[0, "asc"]], // Sort by the first column
            "responsive": true
        });
    });
</script>

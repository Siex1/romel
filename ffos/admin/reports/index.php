<?php 
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");
?>
<div class="content py-5 px-3" style="background-color:#e07b39; color:#fff;">
    <h2>Daily Sales Reports</h2>
</div>

<div class="row flex-column mt-4 justify-content-center align-items-center">
    <div class="col-lg-11 col-md-11 col-sm-12 col-xs-12">
        <!-- Filter Card -->
        <div class="card rounded-0 mb-2 shadow">
            <div class="card-body">
                <fieldset>
                    <legend>Filter</legend>
                    <form id="filter-form">
                        <div class="row align-items-end">
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <label for="date">Choose Date</label>
                                    <input type="date" class="form-control form-control-sm rounded-0" name="date" id="date" value="<?= $date ?>" required>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-12">
                                <div class="form-group">
                                    <button class="btn btn-sm btn-flat" style="background-color:#e07b39; color:#fff; border:none;">
                                        <i class="fa fa-filter"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </fieldset>
            </div>
        </div>
    </div>

    <div class="col-lg-11 col-md-11 col-sm-12 col-xs-12">
        <!-- Sales Table Card -->
        <div class="card rounded-0 mb-2 shadow">
            <div class="card-header py-1" style="background-color:#e07b39; color:#fff;">
                <div class="card-tools">
                    <button class="btn btn-flat btn-sm" id="print" style="background-color:#fff; color:#e07b39; border:1px solid #e07b39;">
                        <i class="fa fa-print"></i> Print
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="container-fluid" id="printout">
                    <table class="table table-bordered">
                        <colgroup>
                            <col width="10%">
                            <col width="15%">
                            <col width="20%">
                            <col width="20%">
                            <col width="20%">
                            <col width="15%">
                        </colgroup>
                        <thead style="background-color:#e07b39; color:#fff;">
                            <tr>
                                <th class="px-1 py-1 text-center">#</th>
                                <th class="px-1 py-1 text-center">Time</th>
                                <th class="px-1 py-1 text-center">Transaction Code</th>
                                <th class="px-1 py-1 text-center">Queue</th>
                                <th class="px-1 py-1 text-center">Processed By</th>
                                <th class="px-1 py-1 text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $g_total = 0;
                            $i = 1;
                            $stock = $conn->query("SELECT * FROM `order_list` WHERE date(date_created) = '{$date}' ORDER BY unix_timestamp(date_created) ASC");
                            while($row = $stock->fetch_assoc()):
                                $user = $conn->query("SELECT username FROM `users` WHERE id= '{$row['user_id']}'");
                                $row['processed_by'] = $user->num_rows > 0 ? $user->fetch_array()[0] : "N/A";
                                $g_total += $row['total_amount'];
                            ?>
                            <tr>
                                <td class="px-1 py-1 align-middle text-center"><?= $i++ ?></td>
                                <td class="px-1 py-1 align-middle"><?= date("h:i A", strtotime($row['date_created'])) ?></td>
                                <td class="px-1 py-1 align-middle"><?= $row['code'] ?></td>
                                <td class="px-1 py-1 align-middle"><?= $row['queue'] ?></td>
                                <td class="px-1 py-1 align-middle"><?= $row['processed_by'] ?></td>
                                <td class="px-1 py-1 align-middle text-right"><?= format_num($row['total_amount'], 2) ?></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($stock->num_rows <= 0): ?>
                                <tr>
                                    <td class="py-1 text-center" colspan="6">No records found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-center">Total Sales</th>
                                <th class="text-right"><?= format_num($g_total,2) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<noscript id="print-header">
    <div>
        <style>
            html{ min-height: unset !important; }
        </style>
        <div class="d-flex w-100 align-items-center">
            <div class="col-2 text-center">
                <img src="<?= validate_image($_settings->info('logo')) ?>" alt="" class="rounded-circle border" style="width:5em; height:5em; object-fit:cover; object-position:center;">
            </div>
            <div class="col-8">
                <div style="line-height:1em">
                    <div class="text-center font-weight-bold h5 mb-0"><?= $_settings->info('name') ?></div>
                    <div class="text-center font-weight-bold h5 mb-0">Daily Sales Report</div>
                    <div class="text-center font-weight-bold h5 mb-0">as of <?= date("F d, Y", strtotime($date)) ?></div>
                </div>
            </div>
        </div>
        <hr>
    </div>
</noscript>

<script>
function print_r(){
    var h = $('head').clone()
    var el = $('#printout').clone()
    var ph = $($('noscript#print-header').html()).clone()
    h.find('title').text("Daily Sales Report - Print View")
    var nw = window.open("", "_blank", "width="+($(window).width() * .8)+",left="+($(window).width() * .1)+",height="+($(window).height() * .8)+",top="+($(window).height() * .1))
    nw.document.querySelector('head').innerHTML = h.html()
    nw.document.querySelector('body').innerHTML = ph[0].outerHTML + el[0].outerHTML
    nw.document.close()
    start_loader()
    setTimeout(()=>{
        nw.print()
        setTimeout(()=>{
            nw.close()
            end_loader()
        }, 200)
    }, 300)
}

$(function(){
    $('#filter-form').submit(function(e){
        e.preventDefault()
        location.href = './?page=reports&'+$(this).serialize()
    })
    $('#print').click(function(){
        print_r()
    })
})
</script>

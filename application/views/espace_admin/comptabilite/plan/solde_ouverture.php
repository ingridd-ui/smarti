<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('comptabilite'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('plancomptable'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('openingbalance'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('openingbalance') . ' : ' . $exercice; ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listcpte'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>comptabilite/solde_ouverture')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <?php if ($isClosed == 0) { ?>
                    <button onclick="ajaxview('<?php echo base_url(); ?>comptabilite/solde_ouverture_setting')" class="btn btn-sm btn-primary"> <i class="fa fa-pencil-square"></i> <?php echo $this->lang->line('maj'); ?></button>
                <?php }else{ ?>
                    <button disabled class="btn btn-sm btn-primary"> <i class="fa fa-pencil-square"></i> <?php echo $this->lang->line('maj'); ?></button>
                <?php } ?>
            </div>
            <!-- Table -->
            <table class="table table-hover" id="dt_ob_listcpte">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('numero'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('intitule'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('debit'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('credit'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            $('#dt_ob_listcpte').DataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language') ?>.js"},
                "pageLength": 50,
                "aLengthMenu": [50, 1000, 10000, 1000000000],
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "dataType": "json",
                    "url": "<?php echo site_url("comptabilite/solde_ouverture_datatable_get_compte") ?>",
                    "type": 'POST'
                },
            });
        }
    });
    skipreadyfunction = true;


    function classe_edit(me) {
        var id = $(me).attr("data-id");
        var param = "id=" + id;
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/classe_edit", false, false, "me", param);
    }

    function classe_add_new() {
        ajaxpopupform("<?php echo base_url(); ?>comptabilite/classe_new", false, false, "me");
    }


</script>


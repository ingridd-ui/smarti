<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>administration/admin_home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('SYS-ADMIN'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('database'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('database'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('database_bkp_list'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>administration/database')"> <i class="fa fa-refresh"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <ul style="margin-bottom: 10px;" class="nav nav-tabs">
            <li class="active"><a data-toggle="tab" href="#installeddb"><?php echo $this->lang->line('installeddb'); ?></a></li>
            <li class=""><a data-toggle="tab" href="#noinstalleddb"><?php echo $this->lang->line('noinstalleddb'); ?></a></li>
        </ul>
        <div style="margin-bottom: 0px;" class="tab-content mgbt-xs-20">
            <div id="installeddb" class="tab-pane active table-responsive"> 
                <table class="table table-hover" id="tb_installeddb">
                    <thead>
                        <tr>
                            <th class="ac">#</th>
                            <th>
                                <?php echo $this->lang->line('designation'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <?php echo $tbody_installed_db; ?>
                </table>
            </div>
            <div id="noinstalleddb" class="tab-pane table-responsive"> 
                <table class="table table-hover" id="tb_noinstalleddb">
                    <thead>
                        <tr>
                            <th class="ac">#</th>
                            <th>
                                <?php echo $this->lang->line('designation'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <?php echo $this->lang->line('action'); ?>
                            </th>
                        </tr>
                    </thead>
                    <?php echo $tbody_noinstalled_db; ?>
                </table>
                <div class="panel-footer ar">
                    <button id="btn_para_new_record_01" onclick="create_new_backup()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newbackup'); ?></button>
                </div>
            </div>
        </div>
        <!-- Table -->

    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {

    });

    var oTable = $("#tb_installeddb, #tb_noinstalleddb").dataTable({
        "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
        "iDisplayLength": 10,
        "aLengthMenu": [10, 25, 50, 100]
    });

    function exchange_database(me) {
        ajaxpopupform("<?php echo base_url(); ?>administration/database_shift_to", false, false, "medium", "selecteddb=" + $(me).attr("data-dbname"));
    }


    function create_new_backup() {
        confirmbox("ajax_create_new_backup()");
    }

    function ajax_create_new_backup() {
        wait();
        $.ajax({
            type: "POST",
            url: "<?php echo base_url() . "administration/database_backup"; ?>",
            success: function (data) {
                var result = isjson(data);
                unwait();
                if (result && result.status == "success") {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url(); ?>administration/database');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }
    
    function install_backup(me) {
        confirmbox("ajax_install_backup('"+ $(me).attr("data-dbname") +"')");
    }

    function ajax_install_backup(dbname) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                dbname:dbname
            },
            url: "<?php echo base_url() . "administration/database_install_backup"; ?>",
            success: function (data) {
                var result = isjson(data);
                unwait();
                if (result && result.status == "success") {
                    notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    ajaxview('<?php echo base_url(); ?>administration/database');
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

</script>


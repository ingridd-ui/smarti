<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('generalite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('activtscholaire'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('activtscholaire'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listeactivitecholaire'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>generalite/activite_scholaire_list')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button   onclick="add_new_activitescholaire(this)" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newactivite'); ?></button>
            </div>
            <table class="table table-hover" id="list_activite_scholaire">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('title'); ?>
                        </th>
                        <th class="ar">
                            <?php echo $this->lang->line('montant'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('datedebut'); ?>
                        </th>
                        <th class="ac">
                            <?php echo $this->lang->line('datefin'); ?>
                        </th>
                        <th style="max-width: 200px;" class="ac">
                            <?php echo $this->lang->line('action'); ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $n = 0;
                    if ($dataset) {
                        foreach ($dataset as $row) {
                            ?>
                            <tr>
                                <td class="ac"><?php echo ++$n; ?></td>
                                <td><?php echo $row->titre; ?></td>
                                <td class="ar"><?php echo gl_format_number($row->montant); ?></td>
                                <td class="ac"><?php echo gl_format_date($row->datedebut); ?></td>
                                <td class="ac"><?php echo gl_format_date($row->datefin); ?></td>
                                <td class="ac">
                                    <button data-target="<?php echo $row->id; ?>" onclick="edit_activite_scholaire(this)" class="btn btn-primary btn-xs" title="<?php echo $this->lang->line('edit'); ?>"><i class='fa fa-pencil'></i></button>
                                    <button id="activite_del_<?php echo $row->id; ?>" data-target="<?php echo $row->id; ?>" onclick="conf_delete_activite_scholaire(this)" class="btn btn-danger btn-xs" title="<?php echo $this->lang->line('delete'); ?>"><i class='fa fa-trash-o'></i></button>
                                </td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#list_activite_scholaire").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
        }
    });
    skipreadyfunction = true;

    function add_new_activitescholaire() {
        ajaxpopupform("<?php echo base_url(); ?>generalite/activite_scholaire_new", false, false, "lg")
    }


    function edit_activite_scholaire(me) {
        var target = $(me).attr("data-target");
        var param = "target=" + target;

        ajaxpopupform("<?php echo base_url(); ?>generalite/activite_scholaire_edit", false, false, "lg", param);

    }


    function conf_delete_activite_scholaire(me) {
        confirmbox("delete_activite_scholaire('" + $(me).attr("id") + "')");
    }

    function delete_activite_scholaire(meID) {
        var target = $("#" + meID).attr("data-target");
        wait();
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/activite_scholaire_delete",
                data: {
                    target: target
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && $.trim(result.status) == "success") {
                        $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord") * 1 - 1)
                        var oTable = $("#list_activite_scholaire").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();
                        reordertable("list_activite_scholaire");
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {

        }

    }


</script>


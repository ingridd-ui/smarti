<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('parameter'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('bank'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('bank'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('liste_bank'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/bank_list')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('bank'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button id="btn_para_new_record_01"  onclick="addnewrecord()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('new'); ?></button>
            </div>
            <table class="table table-hover" id="bank_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac">
                            #
                        </th>
                        <th>
                            <?php echo $this->lang->line('description'); ?>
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
                                <td><?php echo $row->description; ?></td>
                                <td class="ac">
                                    <button class='btn btn-xs btn-primary' 
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            data-target="<?php echo $row->id; ?>" 
                                            id="edit_bank_<?php echo $row->id; ?>"
                                            onclick='edit_bank(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>

                                    <button data-target ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                            class='btn btn-xs btn-danger' id="del_bank_<?php echo $row->id; ?>" 
                                            onclick='confdel_bank(this)'> 
                                        <i class='fa fa-trash-o'></i> 
                                    </button>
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
            var oTable = $("#bank_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            {"bSortable": false}
                        ]
            });
        }
    });
    skipreadyfunction = true;

    function edit_bank(me) {
        if (!$("#edit_bank_description").length) {
            var tr = $(me).parent().parent();

            var v = $(tr).find("td:eq(1)").text();
            $(tr).find("td:eq(1)").empty();
            $($(tr).find("td:eq(1)")).append('<input type="text" class="width-100 validate[required, maxSize[32]]" data-previewvalue="' + v + '" value="' + v + '" id="edit_bank_description" name="edit_bank_description"/>');

            $(me).attr("title", "<?php echo $this->lang->line("save"); ?>");
            $(me).find("i").attr("class", "fa fa-save");
            $(me).attr("onclick", "conf_update_bank(this)");

            var canceller = "#del_bank_" + $(me).attr("data-target");

            $(canceller).attr("onclick", "cancel_edit_bank(this)");
            $(canceller).find("i").attr("class", "fa fa-times");
            $(canceller).attr("title", "<?php echo $this->lang->line("cancel"); ?>");

        } else {
            notify("<?php echo $this->lang->line('rowbeingedit'); ?>", null, "error");
        }
    }

    function cancel_edit_bank(me) {
        var tr = $(me).parent().parent();

        v = $("#edit_bank_description").attr("data-previewvalue");
        $(tr).find("td:eq(1)").empty();
        $($(tr).find("td:eq(1)")).text(v);


        $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
        $(me).find("i").attr("class", "fa fa-trash-o");
        $(me).attr("onclick", "confdel_bank(this)");

        var edit = "#edit_bank_" + $(me).attr("data-target");

        $(edit).attr("onclick", "edit_bank(this)");
        $(edit).find("i").attr("class", "fa fa-pencil");
        $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");
    }

    function conf_update_bank(me) {
        var target = $(me).attr("data-target");
        var a = $("#edit_bank_description").validationEngine("validate");
        if (a) {
            confirmbox("ajax_update_bank(" + target + ")");
        }

    }

    function ajax_update_bank(target) {
        var me = $("#del_bank_" + target);

        var code = $(me).attr("data-target"),
                description = $("#edit_bank_description").val();

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/update_bank",
                data: {
                    target_code: code,
                    description: description
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var tr = $(me).parent().parent();
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");

                        $(tr).find("td:eq(1)").empty();
                        $($(tr).find("td:eq(1)")).text(description);

                        $(me).attr("title", "<?php echo $this->lang->line("delete"); ?>");
                        $(me).find("i").attr("class", "fa fa-trash-o");
                        $(me).attr("onclick", "confdel_bank(this)");

                        var edit = "#edit_bank_" + $(me).attr("data-target");

                        $(edit).attr("onclick", "edit_bank(this)");
                        $(edit).find("i").attr("class", "fa fa-pencil");
                        $(edit).attr("title", "<?php echo $this->lang->line("edit"); ?>");

                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }
    }


    function addnewrecord() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/new_bank", false, false, "me")
    }

    function confdel_bank(me) {
        confirmbox("del_bank_record('" + $(me).attr("id") + "')");
    }

    function del_bank_record(meID) {
        var code = $("#" + meID).attr("data-target");

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/delete_bank",
                data: {
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        // $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord")*1-1)
                        var oTable = $("#bank_rec_datatable").DataTable();
                        oTable.row($("#" + meID).parent().parent())
                                .remove()
                                .draw();

                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify("Code err : " + err, null, "error");
        }

    }
</script>


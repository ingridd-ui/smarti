<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionenseignant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('majenseignant'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('majenseignant'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('list_enseignant'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/enseignant_maj')" > <i class="fa fa-refresh"></i> </div>
                <div onclick="minimize(this)" data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('majenseignant'); ?>" class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>resourcehumaine/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <div class="width-100 text-right koriss-btn-action">
                <button id="btn_para_new_record_01" onclick="enseignant_new()" class="btn btn-sm btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newenseignant'); ?></button>
            </div>
            <table class="table table-hover" id="enseignant_rec_datatable">
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th>
                            <?php echo $this->lang->line('matricule'); ?>
                        </th>
                        <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                        <th>
                            <?php echo $this->lang->line('tel'); ?>
                        </th>
                        <th>
                            <?php echo $this->lang->line('email'); ?>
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
                                <td>
                                    <?php echo $row->matricule; ?>
                                </td>
                                <td>
                                    <?php echo $row->nom . " " . $row->prenom; ?>
                                </td>
                                <td>
                                    <?php echo $row->tel; ?>
                                </td>
                                <td>
                                    <?php echo $row->email; ?>
                                </td>
                                <td class="ac">
                                    <button class='btn btn-xs btn-primary' 
                                            data-code ="<?php echo $row->id; ?>"
                                            title="<?php echo $this->lang->line('edit'); ?>" 
                                            id="btn_ens_edit_<?php echo $row->id; ?>"
                                            onclick='enseignant_edit(this)'> 
                                        <i class='fa fa-pencil'></i> 
                                    </button>
        <!--                                <button data-code ="<?php echo $row->id; ?>" 
                                            title="<?php echo $this->lang->line('delete'); ?>" 
                                            class='btn btn-xs btn-danger' id="del09-<?php echo $row->id; ?>" 
                                            onclick='confdel_record(this)'> 
                                        <i class='fa fa-trash-o'></i> 
                                    </button>-->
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
            var oTable = $("#enseignant_rec_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                    echo $this->session->userdata('language');
                    ;
                    ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100]
            });

        }
    });
    skipreadyfunction = true;


    function enseignant_edit(me) {
        var param = "target_code=" + $(me).attr("data-code");
        $("#enseignant_rec_datatable").attr("currentEdit", $(me).attr("id"));
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/enseignant_edit", false, false, "lg", param);

    }

    function enseignant_new() {
        ajaxpopupform("<?php echo base_url(); ?>resourcehumaine/enseignant_new", false, false, "lg");
    }

    function confdel_record(me) {
        confirmbox("del_record('" + $(me).attr("id") + "')", "<?php echo $this->lang->line('jsconfdeletemsg'); ?>");
    }

    function del_record(meID) {
        var code = $("#" + meID).attr("data-code");

        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/delete_enseignant",
                data: {
                    code: code
                },
                success: function (data) {
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        $("#btn_para_new_record_01").attr("data-totalrecord", $("#btn_para_new_record_01").attr("data-totalrecord") * 1 - 1)
                        var oTable = $("#enseignant_rec_datatable").DataTable();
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

        }

    }
</script>


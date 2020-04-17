<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('cancel_inscription'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('cancel_inscription'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('parameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div   class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">
                    <form style="padding-top:10px;" class="form-horizontal">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("annee"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="cancel_ins_previewyear" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                                            <option value="<?php echo $idyear; ?>"><?php echo $scholaryear; ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="cancel_ins_filiere_search" class="width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="cancel_ins_niveau_search" class="width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="get_etudiant_list(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('inscription_to_cancel'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_cancel')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>
                <div  data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" onclick="closewindow(this)" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div class="table-responsive">
            <table id="list_etudiant" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('matricule'); ?></th>
                        <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th></th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="panel-footer ar">        
        </div>
    </div> <!-- Main content end -->
</div>

<script type="text/javascript">
    $(document).ready(function () {
        var oTable = $("#list_etudiant").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 25, 50, 100],
            "sPaginationType": "full_numbers"
        });
        $("#tab_data select").select2({});
    });

    function get_etudiant_list(me) {
        try {
            if ($("#cancel_ins_filiere_search").val() == "" || $("#cancel_ins_niveau_search").val() == '') {
                return 0;
            }
            var oTable = $("#list_etudiant").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/etudiant_get_list",
                type: "post",
                data: {
                    annee: $("#cancel_ins_previewyear").val(),
                    filiere: $("#cancel_ins_filiere_search").val(),
                    niveau: $("#cancel_ins_niveau_search").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td> \
                                      <div title="<?php echo $this->lang->line('cancelthisIns'); ?>" class="ac width-100"> <a data-target="' + result.records[i].id + '" id="can_ins_' + result.records[i].id + '" href="javascript:" onclick="conf_cancel_inscription(this)" class="btn btn-danger btn-xs"> <i class="fa fa fa-trash-o"></i> </a> </div>\
                                    </td>'
                                ]);
                            }

                        } else {
                            notify("<?php echo $this->lang->line('notfoundetudiant'); ?>", null, "warning");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }

    function conf_cancel_inscription(me) {
        confirmbox("ajax_cancel_inscription('" + $(me).attr("id") + "')");
    }

    function ajax_cancel_inscription(me) {
        me = "#" + me;
        var target = $(me).attr("data-target");
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_cancel_confirm",
                type: "post",
                data: {
                    etudiant: target,
                    annee: $("#cancel_ins_previewyear").val(),
                    filiere: $("#cancel_ins_filiere_search").val(),
                    niveau: $("#cancel_ins_niveau_search").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        var oTable = $("#list_etudiant").DataTable();
                        oTable.row($(me).parents('tr'))
                                .remove()
                                .draw();
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }
</script>


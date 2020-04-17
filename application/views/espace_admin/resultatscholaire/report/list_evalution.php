<style>
    .tab-pane{
        padding-top: 15px !important;
    }

    .form-actions{
        background: #E5E5E5;
        margin: -10px;
    }

    #option_panel .form-wizard .nav > li > a {
        padding: 7px;
    }



</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('note_evaluation'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('note_evaluation'); ?>
    </h1>
    <!-- Table -->
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div class="tab-content mgbt-xs-20">
                <div id="tab_data" class="tab-pane active">
                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="evaluation_clear_liste_etudiant()" id="evaluation_note_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="evaluation_clear_liste_etudiant()" id="evaluation_note_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><a  onclick="evaluation_get_liste_matiere()" class="btn-link"><?php echo $this->lang->line("matiere"); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="set_evaluation_code()" placeholder="<?php echo $this->lang->line("matiere"); ?>" name="evaluation_matiere" id="evaluation_matiere" class="validate[required] width-100">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div  class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="evaluation_filter_periode(this)" id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("periodescholaire"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onclick="evaluation_clr_dt()" id="para_periode" placeholder="<?php echo $this->lang->line("periodescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsPeriode->getSelectOption("description", NULL, 'idAnnee'); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-5 control-label"><a  onclick="evaluation_get_liste_evaluation()" class="btn-link"><?php echo $this->lang->line("listevaluation"); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-sm-7 controls">
                                        <select id="evaluation_list" class="width-100" placeholder="<?php echo $this->lang->line('listevaluation'); ?>">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div id="tab_column" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-md-7">

                        </div>
                    </div>
                </div>
                <div id="tab_other" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-md-7">
                            <div class="form-group">
                                <label class="col-sm-4 control-label"><?php echo $this->lang->line("reportheader"); ?></label>
                                <div class="col-sm-7 controls">
                                    <select id="para_reportheader" placeholder="<?php echo $this->lang->line("reportheader"); ?>" class="validate[required] width-100">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="evaluation_get_list_note_pdf()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('searchresult'); ?></h3>
            <div class="vd_panel-menu">
                <div class=" menu entypo-icon smaller-font">
                    <div data-action="click-trigger"  class="menu-trigger"> <i class="fa fa-gear"></i> </div>
                    <div class="vd_mega-menu-content  width-xs-2  left-xs" data-action="click-target" style="display: none;">
                        <div class="child-menu">
                            <div class="content-list content-menu">
                                <ul class="list-wrapper pd-lr-10">
                                    <li> <a onclick="export_to_pdf(this)" href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-pdf-o"></i></div> <div class="menu-text"><?php echo $this->lang->line('export_to_pdf'); ?></div> </a> </li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-excel-o"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('export_to_excel'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('evaluation'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div class="hide" id="row_dt_evaluation_list_note">
            <table id="dt_evaluation_list_note" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('matricule'); ?></th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('tel'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('note'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>

        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#dt_evaluation_list_note").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers", "aoColumns":
                        [
                            null,
                            null,
                            null,
                            null,
                            null
                        ]
            });
            $("#evaluation_note_filiere, #para_anneescholaire, #evaluation_note_niveau, #evaluation_list, #evaluation_matiere, #para_periode").select2({allowClear: true});
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;

    function evaluation_clear_liste_etudiant() {
        evaluation_clr_dt();
        $('#evaluation_matiere, #evaluation_list').select2("val", "").empty();
    }

    function evaluation_clr_dt() {
        var oTable = $("#dt_evaluation_list_note").dataTable();
        oTable.fnClearTable();
    }

    function evaluation_get_liste_matiere() {
        $('#evaluation_matiere').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                filiere: $("#evaluation_note_filiere").val(),
                niveau: $("#evaluation_note_niveau").val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/matiere_get_by_niv_filiere",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                    }
                    $('#evaluation_matiere').append(opt);
                }
            }
        });
    }

    function evaluation_filter_periode(me) {
        evaluation_clr_dt();
        year = $("#para_anneescholaire").val();
        niveau = $("#classe_list option:selected").attr("data-idNiveau");
        $("#para_periode option").each(function () {
            if ($(this).attr("data-idAnnee") == year) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
    }

    function evaluation_get_liste_evaluation() {
        $('#evaluation_list').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                matiere: $("#evaluation_matiere").val(),
                periode: $("#para_periode").val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/get_list_evaluation",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option value="' + result.records[i].id + '">' + result.records[i].code + '</option>';
                    }
                    $('#evaluation_list').append(opt);
                }
            }
        });
    }


    function evaluation_get_list_note(me) {
        try {
            $("#report_engine_displayer").empty().addClass("hide");
            $("#row_dt_evaluation_list_note").removeClass("hide");
            evaluation_clr_dt();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_list_evaluation",
                type: "post",
                data: {
                    evaluation: $("#evaluation_list").val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            var oTable = $("#dt_evaluation_list_note").dataTable();
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + result.records[i].tel + '</td>',
                                    '<td><div class="ac width-100">' + accounting.formatNumber(number_pre_acct_format(result.records[i].note), 2) + '</div></td>'
                                ]);
                            }
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            $(me).button("reset");
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }



    function evaluation_get_list_note_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_dt_evaluation_list_note").addClass("hide");

            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_list_evaluation/pdf",
                type: "post",
                data: {
                    filiere: $("#evaluation_note_filiere option:selected").text(),
                    niveau: $("#evaluation_note_niveau option:selected").text(),
                    evaluation_desc: $("#evaluation_list option:selected").text(),
                    evaluation: $("#evaluation_list").val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#report_engine_displayer").empty().append(result.rpt);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            unwait();
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
        }
    }


</script>


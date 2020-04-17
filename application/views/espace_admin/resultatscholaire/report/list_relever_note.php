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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('relevenote'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('relevenote'); ?>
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
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="relever_clear_liste_etudiant()" id="releve_note_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="relever_clear_liste_etudiant()" id="releve_note_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div  class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="relever_filter_periode(this)" id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("display_mode"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="rpt_rel_note" placeholder="<?php echo $this->lang->line("display_mode"); ?>" class=" width-100">
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("periodescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onclick="relever_clr_dt()" id="para_periode" placeholder="<?php echo $this->lang->line("periodescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsPeriode->getSelectOption("description", NULL, 'idAnnee'); ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_etudiant " class="form-group">
                                    <label class="col-md-4 control-label"><a onclick="releve_get_etudiant_list()" class="btn-link"> <?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="relever_clr_dt()" id="cmb_list_etudiant" class="width-100" placeholder="<?php echo $this->lang->line('etudiant'); ?>">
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
                        <div class="col-xs-12 col-md-8">

                        </div>
                    </div>
                </div>
                <div id="tab_other" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-md-6 col-md-8">
                            <div class="form-group">
                                <label class="col-md-4 control-label"><?php echo $this->lang->line("reportheader"); ?></label>
                                <div class="col-md-8 controls">
                                    <select id="para_reportheader" placeholder="<?php echo $this->lang->line("reportheader"); ?>" class=" width-100">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="panel-footer ar">
                    <button onclick="liste_etudiant_cherche_pdf()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget">
        <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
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
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('relevenote'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home"  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {
        $("#releve_note_niveau, #releve_note_filiere, #cmb_list_etudiant, #para_anneescholaire, #para_periode, #rpt_rel_note").select2({allowClear: true});
     });

    function releve_get_etudiant_list() {
        $('#cmb_list_etudiant').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#releve_note_filiere').val(),
                    niveau: $('#releve_note_niveau').val(),
                    annee: $('#para_anneescholaire').val()
                },
                url: "<?php echo base_url() ?>resultatscholaire/etudiant_get_list",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.records.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option tel="' + result.records[i].tel + '" email="' + result.records[i].email + '"  value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                        }
                        $('#cmb_list_etudiant').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function relever_clear_liste_etudiant() {
        $('#cmb_list_etudiant').select2('val', '').empty();
        relever_clr_dt();
    }

    function relever_clr_dt() {
        $("#dt_note_etudiant tbody").empty();
    }

    function relever_filter_periode(me) {
        relever_clr_dt();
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

    function liste_etudiant_cherche(me) {
        try {
            $("#row_dt_note_etudiant").removeClass("hide");
            $("#report_engine_displayer").addClass("hide");
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_releve_note",
                type: "post",
                data: {
                    periode: $('#para_periode').val(),
                    etudiant: $('#cmb_list_etudiant').val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            $("#dt_note_etudiant tbody").empty().append(result.tbody);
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



    function liste_etudiant_cherche_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_dt_note_etudiant ").addClass("hide");
            relever_clr_dt();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_releve_note/pdf",
                type: "post",
                data: {
                    periode: $('#para_periode').val(),
                    etudiant: $('#cmb_list_etudiant').val(),
                    annee: $("#para_anneescholaire").val(),
                    annee_txt: $("#para_anneescholaire option:selected").text(),
                    periode_txt: $("#para_periode option:selected").text(),
                    etudiant_txt: $("#cmb_list_etudiant option:selected").text()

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

    function refresh_dt_note_etudiant(me) {
        set_option_filter();
        $('#list_etudiant ').select2("val", "").empty();
        $.ajax({
            type: "POST",
            data: {
                year: $("#para_anneescholaire").val(),
                classe: $("#classe_list").val()
            },
            url: "<?php echo base_url() ?>resultatscholaire/refresh_etudiant _list",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option data-tel="' + result.records[i].tel + '" value="' + result.records[i].target + '">' + result.records[i].nompren + '</option>';
                    }
                    $('#list_etudiant ').append(opt);
                }
            }
        });
    }

    function filter_liste_periode(me) {
        var year = $(me).val();
        $("#classe_list").select2("val", "");
        $("#para_periode").select2("val", "");
        $('#list_etudiant ').select2("val", "");
        $("#para_periode option").each(function () {
            if ($(this).attr("data-idAnnee") == year) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
    }

   

</script>


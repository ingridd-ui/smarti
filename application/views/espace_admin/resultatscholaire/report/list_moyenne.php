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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('etatmoyenne'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('etatmoyenne'); ?>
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("advanceoption"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="hide_or_unhide_mat(this)" id="para_advanceoption" placeholder="<?php echo $this->lang->line("advanceoption"); ?>" class=" width-100">
                                            <option value="meu"><?php echo $this->lang->line("moyenneue"); ?></option>
                                            <option value="mmp"><?php echo $this->lang->line("moyenneparmatierperiodik"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                 <div  class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="etatmoy_filter_periode(this)" id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("periodescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onclick="etatmoy_clr_dt()" id="etatmoy_para_periode" placeholder="<?php echo $this->lang->line("periodescholaire"); ?>" class=" width-100">
                                            <option></option>
                                            <?php $rsPeriode->getSelectOption("description", NULL, array('idAnnee','idPeriode_desc')); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="etatmoy_clear_liste_etudiant()" id="etatmoy_note_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="etatmoy_clear_liste_etudiant()" id="etatmoy_note_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><a onclick="etatmoy_ses_get_ue_mat()"  class="btn-link"><?php echo $this->lang->line("ue"); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="moy_ue_clear_moy()" placeholder="<?php echo $this->lang->line("unit_ens"); ?>" name="etatmoy_ue_ue" id="etatmoy_ue_ue" class="validate[required] width-100">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_matiere" class="form-group hide">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("matiere"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select placeholder="<?php echo $this->lang->line("matiere"); ?>" name="etatmoy_matiere_" id="etatmoy_matiere_" class="validate[required] width-100">
                                            <option></option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="rpt_get_list_moyenne(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('etatmoyenne'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>

    <div class="panel-footer ar">
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#list_eleve").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100],
                "sPaginationType": "full_numbers"
            });
            $("#etatmoy_note_filiere, #etatmoy_note_niveau, #para_advanceoption, #etatmoy_ue_ue, #etatmoy_matiere_, #para_anneescholaire, #etatmoy_para_periode").select2({allowClear: true});
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;


    function rpt_get_list_moyenne() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_list_eleve").addClass("hide");

            if ($("#etatmoy_list").val() == "") {
                notify("<?php echo $this->lang->line('please_select_etatmoy'); ?>", null, "warning");
                return 0;
            }
            var oTable = $("#list_eleve").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_list_moyenne/pdf",
                type: "post",
                data: {
                    option: $("#para_advanceoption").val(),
                    annee: $("#para_anneescholaire").val(),
                    periode: $("#etatmoy_para_periode").val(),
                    periode_id_des: $("#etatmoy_para_periode option:selected").attr('data-idPeriode_desc'),
                    filiere: $("#etatmoy_note_filiere").val(),
                    niveau: $("#etatmoy_note_niveau").val(),
                    matiere: $("#etatmoy_matiere_").val(),
                    ue: $("#etatmoy_ue_ue").val(),
                    annee_txt: $("#para_anneescholaire option:selected").text(),
                    periode_txt: $("#etatmoy_para_periode option:selected").text(),
                    filiere_txt: $("#etatmoy_note_filiere option:selected").text(),
                    niveau_txt: $("#etatmoy_note_niveau option:selected").text(),
                    matiere_txt: $("#etatmoy_matiere_ option:selected").text(),
                    ue_txt: $("#etatmoy_ue_ue option:selected").text(),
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
    
    function etatmoy_filter_periode(me) {
        $('#etatmoy_ue_ue, #etatmoy_matiere_').select2('val', '').empty();
        year = $("#para_anneescholaire").val();
        $("#etatmoy_para_periode option").each(function () {
            if ($(this).attr("data-idAnnee") == year) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
    }
    
    function hide_or_unhide_mat(){
        if($('#para_advanceoption').val()=='mmp'){
            $('#row_matiere').removeClass('hide');
        }else {
            $('#row_matiere').addClass('hide');
        }
    }
    
      function etatmoy_ses_get_ue_mat() {
        $('#etatmoy_ue_ue, #etatmoy_matiere_').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#etatmoy_note_filiere').val(),
                    niveau: $('#etatmoy_note_niveau').val(),
                    annee: $('#para_anneescholaire').val()
                },
                url: "<?php echo base_url() ?>resultatscholaire/get_matiere_and_ue",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.matiere.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option data-ue="' + result.matiere[i].idUe + '"   value="' + result.matiere[i].id + '">' + result.matiere[i].code + ' | ' + result.matiere[i].description + '</option>';
                        }
                        $('#etatmoy_matiere_').append(opt);

                        var n = result.ue.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option value="' + result.ue[i].id + '">' + result.ue[i].description + '</option>';
                        }
                        $('#etatmoy_ue_ue').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

</script>


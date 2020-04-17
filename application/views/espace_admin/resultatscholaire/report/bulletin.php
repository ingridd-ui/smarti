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

    td div{
        min-height: 40px;
    }
</style>
<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('report'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('bulletin'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('bulletin'); ?>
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

                    <form id="frm_bulletin" class="form-horizontal">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('option'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="bulletin_option" name="option" placeholder="<?php echo $this->lang->line("option"); ?>" class="validate[required] width-100">
                                            <option value="p"><?php echo $this->lang->line("bullfinperio"); ?></option>
                                            <option value="a"><?php echo $this->lang->line("bullfinannee"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="bulletin_filter_liste_periode(this)" id="bulletin_annee" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line("periodescholaire"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="bulletin_clear_field()" id="bulletin_periode" class="width-100" placeholder="<?php echo $this->lang->line('periodescholaire'); ?>">
                                            <option></option>
                                            <?php $rsperiode->getSelectOption("description", NULL, array('idPeriode', 'idAnnee')); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-5 control-label"></label>
                                    <div class="col-sm-7 controls">
                                        <div class="vd_checkbox checkbox-success">
                                            <input type="checkbox" id="tout_etudiant" value="1">
                                            <label for="tout_etudiant"> <?php echo $this->lang->line("prtoutetud"); ?></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="bulletin_clear_matiere()" id="bulletin_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="bulletin_clear_field()" id="bulletin_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label"><a onclick="bulletin_get_etudiant_list()" class="btn-link"><?php echo $this->lang->line('etudiant'); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-sm-7 controls">
                                        <select onchange="bulletin_clear_pdf_viewer()" id="bulletin_etudiant" name="etudiant" placeholder="<?php echo $this->lang->line("etudiant"); ?>" class="validate[required] width-100">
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
                        <div class="col-xs-12 col-sm-6 col-md-7">

                        </div>
                    </div>
                </div>
                <div id="tab_other" class="tab-pane">
                    <div class="row">
                        <div class="col-xs-12 col-sm-6 col-md-7">
                            <div class="form-group">
                                <label class="col-sm-4 control-label"><?php echo $this->lang->line("reportheader"); ?></label>
                                <div class="col-sm-7 controls">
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
                <button onclick="bulletin_get_pdf(this)" type="button" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span>PDF</h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>    
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div  class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>

        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>

</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {
        $("#frm_bulletin select").select2({allowClear: true});
    });

    function bulletin_filter_liste_periode(me) {
        var year = $(me).val();
        $("#bulletin_periode").select2("val", "");
        $("#bulletin_periode option").each(function () {
            if ($(this).attr("data-idAnnee") == year) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
        bulletin_clear_field();
    }

    function bulletin_clear_pdf_viewer() {
        $("#report_engine_displayer").empty();
    }

    function bulletin_clear_field() {
        $('#bulletin_etudiant').select2('val', '').empty();
        bulletin_clear_pdf_viewer();
    }

    function bulletin_get_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");

            var oTable = $("#list_note_eleve").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/rpt_get_bulletin/pdf",
                type: "post",
                data: {
                    option: $("#bulletin_option").val(),
                    etudiant: $("#bulletin_etudiant").val(),
                    annee: $("#bulletin_annee").val(),
                    annee_txt: $("#bulletin_annee option:selected").text(),
                    periode: $("#bulletin_periode").val(),
                    periode_txt: $("#bulletin_periode option:selected").text(),
                    periode_des_id: $("#bulletin_periode option:selected").attr('data-idPeriode'),
                    filiere: $("#bulletin_filiere").val(),
                    filiere_txt: $("#bulletin_filiere option:selected").text(),
                    niveau: $("#bulletin_niveau").val(),
                    niveau_txt: $("#bulletin_niveau option:selected").text(),
                    option_all: ($('#tout_etudiant').is(':checked')) ? '1':'0'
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

    function bulletin_get_etudiant_list() {
        $('#bulletin_etudiant').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#bulletin_filiere').val(),
                    niveau: $('#bulletin_niveau').val(),
                    annee: $('#bulletin_annee').val()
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
                            opt = opt + '<option data-nompren="' + result.records[i].nompren + '" data-matricule="' + result.records[i].matricule + '"  value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                        }
                        $('#bulletin_etudiant').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

</script>


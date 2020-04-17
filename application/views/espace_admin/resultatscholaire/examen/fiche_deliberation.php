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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('fichedeliberation'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('fichedeliberation'); ?>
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
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="fichedeli_filter_examen()" id="fichedeli_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-3 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="fichedeli_filter_examen()" id="fichedeli_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-3 control-label"></label>
                                    <div class="col-md-7 controls">
                                      <div class="vd_checkbox checkbox-success">
                                        <input type="checkbox" id="garderanonymat" value="1">
                                        <label for="garderanonymat"> <?php echo $this->lang->line("garderanonymat"); ?></label>
                                      </div>
                                    </div>
                                  </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="fichedeli_filter_examen(this)" id="fichedeli_annee" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div id="row_periode" class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("examen"); ?></label>
                                    <div class="col-md-7 controls">
                                        <select onchange="fichedeli_clear_pdf_viewer()" id="fichedeli_examen_liste" name="examen" placeholder="<?php echo $this->lang->line("examen"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsexamen->getSelectOption("code", FALSE, array('idFiliere', 'idNiveau', 'idAnnee')); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="export_to_pdf(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                </div>
                <div data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('inscription_to_cancel'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div data-redirect-link="<?php echo base_url(); ?>resultatscholaire/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>

        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {
        $("#fichedeli_filiere, #fichedeli_niveau, #fichedeli_examen_liste, #fichedeli_annee").select2();
        clear_menu_errors();
    });
    
    function fichedeli_clear_pdf_viewer() {
        $("#report_engine_displayer").empty();
    }
    
    function fichedeli_filter_examen(me) {
        var filiere = $("#fichedeli_filiere").val(), niveau = $("#fichedeli_niveau").val(), annee = $("#fichedeli_annee").val() ;
        $('#note_matiere').empty();
        if (filiere > 0 && niveau > 0) {
            $("#fichedeli_examen_liste option").each(function () {
                if ($(this).attr("data-idFiliere") == filiere && $(this).attr("data-idNiveau") == niveau && $(this).attr("data-idAnnee") == annee) {
                    $(this).removeClass("hide");
                } else {
                    $(this).addClass("hide");
                }
            });
        } else {
            if (filiere > 0) {
                $("#fichedeli_examen_liste option").each(function () {
                    if ($(this).attr("data-idFiliere") == filiere && $(this).attr("data-idAnnee") == annee) {
                        $(this).removeClass("hide");
                    } else {
                        $(this).addClass("hide");
                    }
                });
            } else {
                if (niveau > 0) {
                    $("#fichedeli_examen_liste option").each(function () {
                        if ($(this).attr("data-idNiveau") == niveau && $(this).attr("data-idAnnee") == annee) {
                            $(this).removeClass("hide");
                        } else {
                            $(this).addClass("hide");
                        }
                    });
                } else {
                    $("#fichedeli_examen_liste option").removeClass('hide');
                }
            }
        }
        fichedeli_clear_field();
    }

    function export_to_pdf() {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/examen_fiche_deliberation/true",
                type: "post",
                data: {
                    export:true,
                    niveau: $("#fichedeli_niveau").val(),
                    filiere: $("#fichedeli_filiere").val(),
                    annee: $("#fichedeli_annee").val(),
                    annee_txt: $("#fichedeli_annee option:selected").text(),
                    niveau_txt: $("#fichedeli_niveau option:selected").text(),
                    filiere_txt: $("#fichedeli_filiere option:selected").text(),
                    examen: $("#fichedeli_examen_liste").val(),
                    anonymat: ($("#garderanonymat").is(":checked")) ? 1:0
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
    function filter_liste_periode(me) {
        var year = $(me).val();
        $("#fichedeli_periode").select2("val", "");
        $("#fichedeli_periode option").each(function () {
            if ($(this).attr("data-idAnnee") == year) {
                $(this).removeClass("hide");
            } else {
                $(this).addClass("hide");
            }
        });
    }

    function set_advanceoption() {
        if ($("#para_advanceoption").val() == 'periode') {
            $("#row_periode").removeClass("hide");
        } else {
            $("#row_periode").addClass("hide");
        }
    }
</script>


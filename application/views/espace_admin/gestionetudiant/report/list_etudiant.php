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
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('list_etudiant'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('list_etudiant'); ?>
    </h1>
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
                    <form id="frm_lst_etudiant" class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("displaymode"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="displaymode" class="width-100 validate[required]">
                                            <option value="pdf">PDF</option>
                                            <option value="excel">Excel</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="para_anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="rpt_liste_etud_filiere" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="rpt_liste_etud_niveau" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="col-xs-12 col-sm-6 col-md-6">
                                
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("orderaffich"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="orderaffich"  class="width-100 validate[required]">
                                            <option value="alpha"><?php echo $this->lang->line("ordrealpha"); ?></option>
                                            <option value="numinscrit"><?php echo $this->lang->line("numinscrit"); ?></option>
                                            <option value="age"><?php echo $this->lang->line("parage"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("choixcollonne"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="choixcollonne"  class="width-100 validate[required]">
                                            <option value="lstsimple"><?php echo $this->lang->line("lstsimple"); ?></option>
                                            <option value="lstsimpleagelieu"><?php echo $this->lang->line("lstsimpleagelieu"); ?></option>
                                            <option value="lstetcont"><?php echo $this->lang->line("lstetcont"); ?></option>
                                            <option value="lstcoorparent"><?php echo $this->lang->line("lstcoorparent"); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('nombrecollonnevied'); ?></label>
                                    <div class="col-md-8 controls">
                                        <input id='nombrecollonneviede' name="nombrecollonneviede" class="validate[maxSize[16]]" type="text" placeholder="<?php echo $this->lang->line('nombrecollonneviede'); ?>" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="liste_etudiant_cherche(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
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
                                    <li> <a onclick="lst_etudiant_export_to_pdf(this)" href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-pdf-o"></i></div> <div class="menu-text"><?php echo $this->lang->line('export_to_pdf'); ?></div> </a> </li>
                                    <li> <a onclick="download_liste_etudiant()" href="javascript:"> <div class="menu-icon"><i class=" fa fa-file-excel-o"></i></div> <div class="menu-text"><?php echo $this->lang->line('export_to_excel'); ?></div> </a> </li>
                                    <li class="line"></li>
                                    <li> <a href="javascript:"> <div class="menu-icon"><i class="fa fa-refresh"></i></div> <div class="menu-text forbiden"><?php echo $this->lang->line('refresh'); ?></div> </a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" data-window-type="flatdiv" data-title="<?php echo $this->lang->line('rpt_liste_etud_to_cancel'); ?>" class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div data-redirect-link="<?php echo base_url(); ?>gestionetudiant/home" class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">

        </div>
    </div>
</div> <!-- Main content end -->


<script type="text/javascript">
    $(document).ready(function () {

        if (!skipreadyfunction) {
            var oTable = $("#list_etudiant").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                                            echo $this->session->userdata('language');
                                            ;
                                            ?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 15, 25, 50, 100]
            });
            $("#frm_lst_etudiant select").select2();
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;

    function liste_etudiant_cherche(me) {
        if($('#displaymode').val()=='pdf'){
            lst_etudiant_export_to_pdf();
        }else{
            download_liste_etudiant();
        }
    }



    function lst_etudiant_export_to_pdf() {
        try {
            $("#report_engine_displayer").empty().removeClass("hide");
            $("#row_list_etudiant").addClass("hide");

            if ($("#para_classe").val() == "") {
                notify("<?php echo $this->lang->line('please_select_class'); ?>", null, "warning");
                return 0;
            }
            var oTable = $("#list_etudiant").dataTable();
            oTable.fnClearTable();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/rpt_get_list_etudiant/export",
                type: "post",
                data: {
                    annee: $("#para_anneescholaire").val(),
                    filiere: $("#rpt_liste_etud_filiere").val(),
                    niveau: $("#rpt_liste_etud_niveau").val(),
                    filiere_txt: $("#rpt_liste_etud_filiere option:selected").text(),
                    niveau_txt: $("#rpt_liste_etud_niveau option:selected").text(),
                    orderby: $("#orderaffich").val(),
                    choixcollonne: $("#choixcollonne").val(),
                    nombrecollonnevide: $("#nombrecollonneviede").val(),
                    option: 'pdf'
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

    function download_liste_etudiant() {
        if ($("#classe_list").val() == "") {
            notify("<?php echo $this->lang->line('noneclasseselected'); ?>", null, "warning");
            return 0;
        }
        window.location = "<?php echo base_url(); ?>gestionetudiant/rpt_liste_etudiant_excel/" + $("#para_anneescholaire").val() + "/" + $("#rpt_liste_etud_filiere").val() + "/" + $("#rpt_liste_etud_niveau").val();
    }

</script>


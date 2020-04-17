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
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('ficheinscription'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('ficheinscription'); ?>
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

                    <form class="form-horizontal">
                        <div class="row">
                            <div class="col-xs-12 col-sm-6 col-md-6">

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
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                 <button onclick="get_fiche_vierge(this)" class="btn btn-primary"> <i class="fa fa-gear"></i> <?php echo $this->lang->line('ficheviere'); ?></button>
                <button onclick="liste_etudiant_cherche(this)" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>

    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"> <span class="menu-icon"> 
                    <i class="fa fa-puzzle-piece"></i> 
                </span><?php echo $this->lang->line('listeins'); ?></h3>
            <div class="vd_panel-menu">
                <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/fiche_inscription')" > <i class="fa fa-refresh"></i> </div>
                <div class="menu entypo-icon forbiden"> <i class="fa fa-minus"></i> </div>       
                <div class="menu entypo-icon forbiden"> <i class="fa fa-times"></i> </div>
            </div>
        </div>
        <!-- Table -->
        <div id="row_list_etudiant">
            <table id="list_etudiant" data-current-target="" class="table table-hover" >
                <thead>
                    <tr>
                        <th class="ac" style="max-width:30px;">#</th>
                        <th><?php echo $this->lang->line('matricule'); ?></th>
                        <th><?php echo $this->lang->line('nompren'); ?></th>
                        <th><?php echo $this->lang->line('datenaiss'); ?></th>
                        <th><?php echo $this->lang->line('lieunaiss'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('dateInscription'); ?></th>
                        <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <div class="panel-footer ar">



    </div>
</div> <!-- Main content end -->
<koriss class="hide" id="koriss_rpt_stat_header">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('statetud'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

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
            $("#rpt_liste_etud_filiere, #rpt_liste_etud_niveau, #para_anneescholaire").select2();
            clear_menu_errors();
        }
    });


    skipreadyfunction = true;
    
    function get_fiche_vierge(me) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/fiche_inscription_pdf",
                type: "post",
                data: {
                    etudiant: 0,
                    dateInscription: $(me).attr('data-date'),
                    filiere: $('#rpt_liste_etud_filiere option:selected').text(),
                    niveau: $('#rpt_liste_etud_niveau option:selected').text(),
                    annee: $('#para_anneescholaire option:selected').text()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            popupform($('#koriss_rpt_stat_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.rpt + '</div>', false, false, 'lg');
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
    
    function new_inscription_pedagique(){
        ajaxview('<?php echo base_url() ?>gestionetudiant/inscription');
    }
    
    function liste_etudiant_cherche(me) {
        try {
            $("#report_engine_displayer").empty().addClass("hide");
            $("#row_list_etudiant").removeClass("hide");

            if ($("#para_classe").val() == "") {
                notify("<?php echo $this->lang->line('please_select_class'); ?>", null, "warning");
                return 0;
            }
            wait();
            var oTable = $("#list_etudiant").dataTable();
            oTable.fnClearTable();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/rpt_get_attestation_inscription",
                type: "post",
                data: {
                    annee: $("#para_anneescholaire").val(),
                    filiere: $("#rpt_liste_etud_filiere").val(),
                    niveau: $("#rpt_liste_etud_niveau").val()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            for (i = 0; i < n; i++) {
                                var btn = '<button id="btn_pdf_' + result.records[i].targetCode + '" data-id="' + result.records[i].targetCode + '" data-date="' + result.records[i].dateInscrit + '" onclick="get_fiche_inscription(this)" typpe="button" class="btn btn-xs btn-primary"><i class="fa fa-file-pdf-o"></i></button>';
                                var a = oTable.fnAddData([
                                    '<td><div class="ac width-100"> ' + (i + 1) + '</div></td>',
                                    '<td>' + result.records[i].matricule + '</td>',
                                    '<td>' + result.records[i].nompren + '</td>',
                                    '<td>' + date_format(result.records[i].dateNaiss) + '</td>',
                                    '<td>' + result.records[i].lieuNaiss + '</td>',
                                    '<td><div class="ac width-100">' + date_format(result.records[i].dateInscrit) + '</div></td>',
                                    '<td><div class="ac width-100">' + btn + '</div></td>'
                                ]);
                            }
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsfailend'); ?> : " + err, null, "error");
            $(me).button("reset");
        }
    }

    function get_fiche_inscription(me) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/fiche_inscription_pdf",
                type: "post",
                data: {
                    etudiant: $(me).attr('data-id'),
                    dateInscription: $(me).attr('data-date'),
                    filiere: $('#rpt_liste_etud_filiere option:selected').text(),
                    niveau: $('#rpt_liste_etud_niveau option:selected').text(),
                    annee: $('#para_anneescholaire option:selected').text()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            popupform($('#koriss_rpt_stat_header').html() + '<div class="width-100 ks-rpt-contenair">' + result.rpt + '</div>', false, false, 'lg');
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


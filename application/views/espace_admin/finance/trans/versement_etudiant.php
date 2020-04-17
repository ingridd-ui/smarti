<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:"> <?php echo $this->lang->line('paiementrecu'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('versementetudiant'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('versementetudiant'); ?>
    </h1>
    <div class="panel widget light-widget panel-bd-top">
        <div class="panel-heading bordered">
            <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('searchparameter'); ?></h3>
            <div class="vd_panel-menu">
                <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
            </div>
        </div>
        <div class="panel-body" style="display: block; padding: 10px 0 0;">
            <div  class="tab-content mgbt-xs-20">
                <div id="tab_para" class="tab-pane active">
                    <form role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ve_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"> <?php echo $this->lang->line('advanceoption'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="advanceoption" name="advanceoption" placeholder="<?php echo $this->lang->line('presentationrecette'); ?>" class="validate[required] width-100">
                                            <option value="detailler"><?php echo $this->lang->line('recettedetaille'); ?></option>
                                            <option value="grouper"><?php echo $this->lang->line('recettegrouper'); ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("date"); ?></label>
                                    <div class="col-md-8 controls">
                                        <div class="input-group input-border"> 
                                            <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                            <input value="<?php echo $dd; ?>" id="ve_startdate" name="startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                                            <input value="<?php echo $df ?>" id="ve_enddate" name="enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("au"); ?> dd/mm/yyyy">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("remarque"); ?></label>
                                    <div class="col-md-8 controls">
                                        <input value="<?php echo $remarque ?>" class="width-100" type="text" id="ve_remarque" name="remarque" placeholder="<?php echo $this->lang->line("remarque"); ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('anneescholaire'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="anneescholaire" name="anneescholaire" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                            <option value="<?php echo $currentYear->id ?>"><?php echo $currentYear->description ?></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ve_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option><?php echo $this->lang->line('ttfiliereconf'); ?></option>
                                            <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="ve_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option><?php echo $this->lang->line('ttniveauconf'); ?></option>
                                            <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                        </select>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="panel-footer ar">
                <button onclick="versement_etudiant_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_remise_versement">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon">
                        <i class="fa fa-puzzle-piece"></i>
                    </span><?php echo $this->lang->line('listeversement'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/versement_etudiant')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <button type="button" onclick="versement_etudiant_new()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newversement'); ?></button>
                </div>
                <?php
                if ($displaymode == 'pdf') {
                    ?>
                    <div id="report_engine_displayer" class="width-100 ks-rpt-contenair">
                        <object style='width: 100%; height: 100%;' data='<?php echo $url ?>' type='application/pdf'> <p>Not found</p></object> 
                    </div>
                    <?php
                } else {
                    ?>
                    <table class="table table-hover" id="evaluation_datatable">
                        <thead>
                            <tr>
                                <th class="ac">
                                    <input type="checkbox" onchange="check_uncheck_all(this)" value="" />
                                </th>
                                <th>
                                    <?php echo $this->lang->line('numversement'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('date'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('etudiant'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('remarque'); ?>
                                </th>
                                <th class="ar">
                                    <?php echo $this->lang->line('montantverser'); ?>
                                </th>
                                <th style="max-width: 200px;" class="ac">
                                    <?php echo $this->lang->line('action'); ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($dataset) {
                                $i = 1;
                                foreach ($dataset as $row) {
                                    ?>
                                    <tr>
                                        <td class="ac">
                                            <?php if ($row->isConfirmed) { ?>
                                                -
                                            <?php } else {
                                                ?>
                                                <input class="etudiant_ck" type="checkbox" name="versement[]" value="<?php echo $row->id ?>" />
                                            <?php }
                                            ?>
                                        </td>
                                        <td><?php echo $row->numVersement; ?></td>
                                        <td><?php echo gl_format_date($row->dateVersement) ?></td>
                                        <td><?php echo $row->etudiant ?></td>
                                        <td><?php echo $row->remarque ?></td>
                                        <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                        <td class="ac">
                                            <button title="<?php echo $this->lang->line('recu'); ?>" id="ve_btn_recu_<?php echo $row->id ?>"  data-versement='<?php echo $row->id ?>' onclick="recu_versement(this)" type="button" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></button>
                                            <?php if (!$row->isConfirmed) { ?>
                                                <button title="<?php echo $this->lang->line('delete'); ?>" id="ve_btn_del_<?php echo $row->id ?>" data-reference='<?php echo $row->reference ?>' data-compte='<?php echo $row->idCompte ?>' data-versement='<?php echo $row->id ?>' data-montant='<?php echo $row->montant ?>' data-etudiant='<?php echo $row->idEtudiant ?>' onclick="conf_delete_versement(this)" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                    <?php
                }
                ?>
            </div>
            <div class="panel-footer al">
                <button onclick="conf_confirm_versement()" type="button" class="btn btn-success"><i class="fa fa-thumbs-up"></i> <?php echo $this->lang->line('confirm'); ?></button>
            </div> 
        </form>
    </div>
</div> <!-- Main content end -->

<koriss class="hide" id="koriss_rpt_ver">
    <div style="margin-bottom: 10px; background: #424242;" class="panel-heading">
        <h3 style="color: #FFF;" class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('versementetudiant'); ?> / PDF</h3>
        <div style="margin-top: 20px; margin-right: 10px;" class="vd_panel-menu">
            <div  class="menu entypo-icon forbiden" > <i class="fa fa-refresh"></i> </div>
            <div  class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
            <div  onclick="closepopupform()" class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
        </div>
    </div>
</koriss>

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#evaluation_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language');?>.js"},
                "iDisplayLength": 5,
                "aLengthMenu": [5, 10, 25, 50, 100],
                "sPaginationType": "full_numbers",
                "order": [[0,"desc"]]
            });

        }
        $("#tab_para select").select2({allowClear: true});
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });
    skipreadyfunction = true;

    function check_uncheck_all(me) {
        if ($(me).is(':checked')) {
            $('.etudiant_ck').prop('checked', true);
        } else {
            $('.etudiant_ck').prop('checked', false);
        }
    }

    function conf_confirm_versement() {
        confirmbox('confirm_versement()');
    }

    function confirm_versement() {
        var myform = $("#frm_remise_versement");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>finance/versement_etudiant_confirm",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>finance/versement_etudiant');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

    function versement_etudiant_new() {
        ajaxpopupform("<?php echo base_url(); ?>finance/versement_etudiant_new", false, false, "lg");
    }

    function conf_delete_versement(me) {
        confirmbox('delete_versement("#' + $(me).attr('id') + '")');
    }

    function delete_versement(me) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                versement: $(me).attr('data-versement'),
                etudiant: $(me).attr('data-etudiant'),
                montant: $(me).attr('data-montant'),
                compte: $(me).attr('data-compte'),
                reference: $(me).attr('data-reference')
            },
            url: "<?php echo base_url() . "finance/versement_etudiant_delete"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/versement_etudiant');
                            closepopupform();
                            break;
                        case "notauthorize":
                            popupform(result.view, false, result.footer, 'me');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                }
            }
        });
    }

    function versement_etudiant_search() {
        var para = "search=1&filiere=" + $('#ve_filiere').val() + "&niveau=" + $('#ve_niveau').val() + "&option=" + $('#advanceoption').val() +
                    "&niveau_txt=" + $('#ve_niveau option:selected').text() +  "&filiere_txt=" + $('#ve_filiere  option:selected').text() + "&annee_txt=" + $('#anneescholaire  option:selected').text() +
                    "&dd=" + $('#ve_startdate').val() + "&df=" + $('#ve_enddate').val() + "&remarque=" + $('#ve_remarque').val() + "&displaymode=" + $('#ve_viewmode').val();
        ajaxview("<?php echo base_url(); ?>finance/versement_etudiant", null, para);
    }

    function recu_versement(me) {
        try {
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>finance/versement_etudiant_recu",
                data: {
                    versement: $(me).attr('data-versement')
                },
                success: function (data) {
                    var result = isjson(data);
                    if (result) {
                        switch ($.trim(result.status)) {
                            case "success":
                                popupform($('#koriss_rpt_ver').html() + '<div class="width-100 ks-rpt-contenair">' + result.view + '</div>', false, false, 'lg');
                                break;
                            default :
                                notify("<?php echo $this->lang->line('msg_fail'); ?>", null, "error");
                                break;
                        }
                    } else {
                        notify("<?php echo $this->lang->line('msg_server_error'); ?>", null, "error");
                    }
                    unwait();
                }
            });
        } catch (err) {
            unwait();
            alert(err)
        }
    }

</script>


<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('autrechargeetudiant'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('autrechargeetudiant'); ?>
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
                    <form id="frm_chetl" role="form" action="#" class="form-horizontal">
                        <div style="margin-top: 20px;" class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-5 control-label"> <?php echo $this->lang->line('modeaffichage'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="che_viewmode" name="viewmode" placeholder="<?php echo $this->lang->line('viewmode'); ?>" class="validate[required] width-100">
                                            <option value="tabulaire"><?php echo $this->lang->line('tabulaire'); ?></option>
                                            <option value="pdf">PDF</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('anneescolaire'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="anneescolaire" name="anneescolaire" placeholder="<?php echo $this->lang->line("anneescolaire"); ?>" class="validate[required] width-100">
                                            <?php echo $rsAnnee->getSelectOption('description', $annee); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"><?php echo $this->lang->line('typecharge'); ?></label>
                                    <div class="col-md-7 controls">
                                        <select id="che_typecharge" name="typecharge" placeholder="<?php echo $this->lang->line("typecharge"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rstype->getSelectOption("libelle", $type); ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="che_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description", $filiere); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-md-8 controls">
                                        <select id="che_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description", $niveau); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><a  onclick="get_liste_etudiant()" class="btn-link"><?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="nche_displays_details()" placeholder="<?php echo $this->lang->line("etudiant"); ?>" name="etudiant" id="lst_etudiant" class="validate[required] width-100">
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
                <button onclick="charge_etudiant_search()" type="button" class="btn btn-info"><i class="fa fa-search"></i> <?php echo $this->lang->line('search'); ?></button>
            </div>  
        </div>
    </div>
    <div class="panel widget light-widget panel-bd-top">
        <form class="form-horizontal" id="frm_charge_etud">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon">
                        <i class="fa fa-puzzle-piece"></i>
                    </span><?php echo $this->lang->line('listecharges'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/charge_etudiant')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon"> <i class="fa fa-minus"></i> </div>
                    <div  class="menu entypo-icon"> <i class="fa fa-times"></i> </div>
                </div>
            </div>
            <!-- Table -->
            <div class="table-responsive">
                <div class="width-100 text-right koriss-btn-action">
                    <button type="button" onclick="new_affectation_charge()" class="btn btn-primary"> <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newchindi'); ?></button>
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
                                    <?php echo $this->lang->line('numcharge'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('date'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('etudiant'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('typecharge'); ?>
                                </th>
                                <th>
                                    <?php echo $this->lang->line('remarque'); ?>
                                </th>
                                <th class="ar">
                                    <?php echo $this->lang->line('montant'); ?>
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
                                                <input class="etudiant_ck" type="checkbox" name="charge[]" value="<?php echo $row->id ?>" />
                                            <?php }
                                            ?>
                                        </td>
                                        <td><?php echo $row->numCharge ?></td>
                                        <td><?php echo $row->dateCharge ?></td>
                                        <td><?php echo $row->etudiant ?></td>
                                        <td><?php echo $row->type ?></td>
                                        <td><?php echo $row->remarque ?></td>
                                        <td class="ar"><?php echo gl_format_number($row->montant) ?></td>
                                        <td class="ac">
                                            <?php if (!$row->isConfirmed) { ?>
                                            <button title="<?php echo $this->lang->line('delete'); ?>" id="che_btn_del_<?php echo $row->id ?>" data-filiere='<?php echo $row->idFiliere ?>' data-annee='<?php echo $row->idAnnee ?>' data-charge='<?php echo $row->id ?>' data-montant='<?php echo $row->montant ?>' data-etudiant='<?php echo $row->idEtudiant ?>' onclick="conf_delete_charge(this)" type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i></button>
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
        </form>
        <div class="panel-footer al">
            <button onclick="conf_confrim_charge()" type="button" class="btn btn-success"><i class="fa fa-thumbs-up"></i> <?php echo $this->lang->line('confirm'); ?></button>
        </div>
    </div>
</div> <!-- Main content end -->

<script type="text/javascript">
    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#evaluation_datatable").dataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php
                echo $this->session->userdata('language');
                ?>.js"},
                "iDisplayLength": 10,
                "aLengthMenu": [10, 25, 50, 100, 10000],
                "sPaginationType": "full_numbers",
                "order": [[0,"desc"]]
            });

        }
        $("#frm_chetl select").select2({allowClear: true});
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

    function conf_confrim_charge() {
        confirmbox('confirm_charge()')
    }

    function confirm_charge() {
        var myform = $("#frm_charge_etud");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>finance/charge_etudiant_confirm",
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
                        ajaxview('<?php echo base_url(); ?>finance/charge_etudiant');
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

    function charge_etudiant_new() {
        ajaxpopupform("<?php echo base_url(); ?>finance/charge_etudiant_new", false, false, "lg");
    }

    function conf_delete_charge(me) {
        confirmbox('delete_charge("#' + $(me).attr('id') + '")');
    }

    function delete_charge(me) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: $(me).attr('data-annee'),
                filiere: $(me).attr('data-filiere'),
                charge: $(me).attr('data-charge'),
                etudiant: $(me).attr('data-etudiant'),
                montant: $(me).attr('data-montant'),
            },
            url: "<?php echo base_url() . "finance/charge_etudiant_delete"; ?>",
            success: function (data) {
                result = isjson(data);
                unwait();
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>finance/charge_etudiant');
                            closepopupform();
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
    
    function get_liste_etudiant() {
        $('#lst_etudiant').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: $("#anneescolaire").val(),
                filiere: $("#che_filiere").val(),
                niveau: $("#che_niveau").val()
            },
            url: "<?php echo base_url() ?>finance/etudiant_get_list",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    var n = result.records.length;
                    var i = 0;
                    var opt = '<option></option>';
                    for (i = 0; i < n; i++) {
                        opt = opt + '<option data-tel="' + result.records[i].tel + '" data-picture="' + result.records[i].picture + '" value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                    }
                    $('#lst_etudiant').append(opt);
                }
            }
        });
    }
    
    function charge_etudiant_search() {
        var para = "search=1&filiere=" + $('#che_filiere').val()
                + "&niveau=" + $('#che_niveau').val()
                + "&type=" + $('#che_typecharge').val()
                + "&annee=" + $('#anneescolaire').val()
                + "&etudiant=" + $('#lst_etudiant').val()
                + "&viewmode=" + $('#che_viewmode').val();
        ajaxview("<?php echo base_url(); ?>finance/charge_etudiant", null, para);
    }
    
    function new_affectation_charge(){
        ajaxview("<?php echo base_url(); ?>finance/charge_etudiant_affectation");
    }
</script>


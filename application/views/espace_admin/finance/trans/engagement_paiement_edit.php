<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>finance/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('finance'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('newengagement'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_movement_stock" class="vd_content-section clearfix"> <!-- Main content start -->
    <h1 class="page-title">
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newengagement'); ?>
    </h1>
    <form class="form-horizontal" id="form_engagement">
        <div id="div_generalite" class="panel widget light-widget panel-bd-top">
            <input type="hidden" name="id" value="<?php echo $engagement->id; ?>" />
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>finance/engagement_paiement_edit',null,'id=<?php echo $engagement->id ?>')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('anneescholaire'); ?></label>
                            <div class="col-md-8 controls">
                                <select  id="gen_anneescholaire" name="annee" placeholder="<?php echo $this->lang->line("anneescholaire"); ?>" class="validate[required] width-100">
                                    <?php $rsAnnee->getSelectOption("description",$engagement->idAnnee); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="engagement_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description", $engagement->idFiliere); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-8 controls">
                                <select id="engagement_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description", $engagement->idNiveau); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><a  onclick="get_liste_etudiant()" class="btn-link"><?php echo $this->lang->line("etudiant"); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-md-8 controls">
                                <select onchange="set_solde_actuelle(this)" placeholder="<?php echo $this->lang->line("etudiant"); ?>" name="etudiant" id="engagement_etudiant" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('soldeactuel'); ?></label>
                            <div class="col-md-8 controls">
                                <input disabled id="soldeactuel" name="soldeactuel" type="text" class="validate[required]" placeholder="<?php echo $this->lang->line('soldeactuel'); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateengagement'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo $engagement->dateEngagement ?>" id="gen_dateengagement" name="dateengagement" class="validate[required] datepicker no-bd" type="text" value="<?php echo date('d/m/Y') ?>" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('engagementprispar'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $engagement->engagementpriepar ?>" id="gen_engagementprispar" name="engagementprispar" type="text" class="validate[required]" placeholder="<?php echo $this->lang->line('engagementprispar'); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('tel'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $engagement->tel ?>" id="gen_engagement_tel" name="tel" type="text" class="validate[required]" placeholder="<?php echo $this->lang->line('tel'); ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea rows="4" id="gen_remarque" name="remarque" class="validate[required]" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[128]]"><?php echo $engagement->remarque ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('datefinengagement'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo $engagement->dateFin ?>" onchange="set_plutard_val(this)" id="gen_dateretourprevu" name="datefinengagement" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('tranchepaiement'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="gen_display_add_row()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block; padding: 10px 0;">
                <table id="dt_gen_engagement_detail" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="min-width:200px;"><?php echo $this->lang->line('libelle'); ?></th>
                            <th><?php echo $this->lang->line('echeance'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('montant'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="gen_tr_add_row">
                            <td><input id="tranche_libelle" type="text" placeholder="<?php echo $this->lang->line('libelle'); ?>"/></td>
                            <td>
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="gen_echeance" class="datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </td>
                            <td><input id="gen_montant" class="ar" type="text" placeholder="0.00"/></td>
                            <td class="ac">
                                <button type="button" onclick="gen_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                        <?php 
                            if($details){
                                foreach ($details as $row) {
                        ?>
                        <tr id="tr_<?php echo str_replace($row->echeance, "/", '_') ?>">
                            <td><input type="hidden" name="libelle[]" value="<?php echo $row->libelle ?>" /><?php echo $row->libelle ?></td>
                            <td><input type="hidden" name="echeance[]" value="<?php echo $row->libelle ?>" /><?php echo $row->echeance ?></td>
                            <td class="ar"><input type="hidden" class="mnt_tranche" name="montant[]" value="<?php echo $row->montant ?>" /><?php echo $row->montant ?></td>
                            <td class="ac">
                               <button onclick="gen_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button> 
                            </td>
                        </tr>
                        <?php
                                }
                            }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div style="margin:0; padding: 0;" class="row">
                    <div class="col-md-6 col-md-offset-6 no-padding">
                        <table id="cmd_table_amt" style="margin:0;" class="table-condensed table">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:middle;"><?php echo $this->lang->line('netapayer'); ?> au plutard <br>le <span id="date_echeance_auplutard"><?php echo $engagement->dateFin ?></span></td>
                                    <td>
                                        <input readonly value="<?php echo $engagement->mntNet ?>" name="mnt_net" type="text" class="form-control width-100 ar disabled" placeholder="0.00" id="gen_montant_net">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-footer ar">
                    <button type="button" onclick="engagement_conf_update()" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
                </div>
            </div>
        </div>
    </form>
</div> <!-- Main content end -->

<style type="text/css">
    .vd_content-section .row {
        margin-bottom: 5px;
    }
    .list-group-item .form-group{
        margin-bottom: 0;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $("#form_engagement select").select2({allowClear: true});
        $("#gen_livre").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_gen_engagement_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100, 200, 1000]
        });
        
        get_liste_etudiant();
        setTimeout(function(){
            $('#engagement_etudiant').select2('val', <?php echo $engagement->idEtudiant ?>);
            set_solde_actuelle();
        },2000);
    });

    function set_plutard_val(me) {
        $('#date_echeance_auplutard').text($(me).val());
    }

    function calculate_som() {
        var total = 0;
        $("#dt_gen_engagement_detail .mnt_tranche").each(function () {
            total += $(this).val()*1;
        });
        $('#gen_montant_net').val(accounting.formatNumber(total, 2));
    }

    function gen_insert_row() {
        var oTable = $("#dt_gen_engagement_detail").dataTable();
        var tr = 'tr_' + $("#gen_echeance").val();
        tr = tr.replace(/\//g,'_');
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('echeanceinv'); ?>", null, "warning");
            return 0;
        }
        var a = oTable.fnAddData([
            '<td><input type="hidden" name="libelle[]" value="' + $("#tranche_libelle").val() + '" />' + $("#tranche_libelle").val() + '</td>',
            '<td><input type="hidden" name="echeance[]" value="' + $("#gen_echeance").val() + '" />' + $("#gen_echeance").val() + '</td>',
            '<td><input type="hidden" class="mnt_tranche" name="montant[]" value="' + accounting.unformat($("#gen_montant").val()) + '" /><div class="ar width-100">' + $("#gen_montant").val() + '</div></td>',
            '<td><div class="ac width-100"><button onclick="gen_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr);
        calculate_som();
    }

    function gen_delete_row(me) {
        var oTable = $("#dt_gen_engagement_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
        calculate_som();
    }

    function engagement_conf_update(option) {
        if (!$('#form_engagement').validationEngine("validate")) {
            return 0;
        }
        confirmbox('engagement_update(' + option + ')');
    }

    function engagement_update() {
        try {
            var frm_ = $("#form_engagement");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>finance/engagement_update",
                type: "post",
                async: false,
                data: _data,
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        ajaxview('<?php echo base_url(); ?>finance/engagement_paiement');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }
    
    function set_solde_actuelle(){
        $("#soldeactuel").val($('#engagement_etudiant option:selected').attr('data-solde'))
    }
    
    function get_liste_etudiant() {
        $('#engagement_etudiant').select2("val", "").empty();
        wait();
        $.ajax({
            type: "POST",
            data: {
                annee: $("#gen_anneescholaire").val(),
                filiere: $("#engagement_filiere").val(),
                niveau: $("#engagement_niveau").val()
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
                        opt = opt + '<option data-solde="' + result.records[i].solde + '" value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                    }
                    $('#engagement_etudiant').append(opt);
                }
            }
        });
    }
    
    
</script>




<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('transaction'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('reinsauto'); ?></li>
        </ul>

        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->
<div class="vd_content-section clearfix"> <!-- Main content start -->
    <form id="frm_reinscription_auto" class="form-horizontal">
        <h1 class="page-title">
            <i class="fa fa-bars"></i> <?php echo $this->lang->line('reinsauto'); ?>
        </h1>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><i class="fa fa-wrench"></i> <?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/reinscripiton_auto')" > <i class="fa fa-refresh"></i> </div>
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                </div>
            </div>
            <div class="panel-body" style="display: block; padding: 10px 0 0;">
                <div class="tab-content mgbt-xs-20">
                    <div style="padding-top: 10px;" id="tab_para_reins" class="tab-pane active">
                        <div class="row">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("dernierannee"); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select onchange="reins_clear_field()" id="dernieranneescholaire" placeholder="<?php echo $this->lang->line("dernierannee"); ?>" class="validate[required] width-100">
                                            <?php $rsAnnee->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="old_filiere" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="old_niveau" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"></label>
                                    <div class="col-sm-8 controls">
                                        <div class="vd_checkbox checkbox-success">
                                            <input onchange="filter_etudiant_by_moyenne(this)" type="checkbox" value="1" id="selectmoyunik">
                                            <label for="selectmoyunik"><?php echo $this->lang->line('selectmoyunik'); ?><input id="moyenne_passage" value="10" style="width: 60px;" type="text" placeholder="0" class="input-border-btm"></label> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label class="col-md-4 control-label"><?php echo $this->lang->line("currentanneescholaire"); ?></label>
                                    <div class="col-md-8 controls">
                                        <select onchange="clear_dt()" id="currentanneescholaire" name="annee" class="validate[required] width-100">
                                            <option value="<?php echo $cy_id; ?>"><?php echo $cy_des; ?></option>
                                            <?php echo (isset($ny_id)) ? '<option value="' . $ny_id . '">' . $ny_des . '</option>' : '' ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="inscription_filiere" name="filiere" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsfiliere->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                                    <div class="col-sm-8 controls">
                                        <select id="inscription_niveau" name="niveau" class="width-100 validate[required]">
                                            <option></option>
                                            <?php $rsniveau->getSelectOption("description"); ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-md-5 control-label"></label>
                                    <div class="col-md-7 controls">

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"> <span class="menu-icon"> 
                        <i class="fa fa-gears"></i> 
                    </span><?php echo $this->lang->line('lstetudiant'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                </div>
            </div>
            <div class="panel-body" style="display: block; padding: 0;">
                <div class="tab-content mgbt-xs-20">
                    <div id="tab_para_reins" class="tab-pane active">
                        <div class="table-responsive">
                            <div class="width-100 text-right koriss-btn-action">
                                <button  type="button" onclick="load_lst_etudiant()(this)" class="btn btn-sm btn-primary"> <i class="fa fa-list-ol"></i> <?php echo $this->lang->line('lster_etudiant'); ?></button>
                            </div>
                            <table class="table table-hover" id="dt_lst_etudiant">
                                <thead>
                                    <tr>
                                        <th>
                                            <?php echo $this->lang->line('matricule'); ?>
                                        </th>
                                        <th style="min-width: 40%;">
                                            <?php echo $this->lang->line('nompren'); ?>
                                        </th>
                                        <th class="ac">
                                            <?php echo $this->lang->line('moyfinale'); ?>
                                        </th>
                                        <th class="ar">
                                            <?php echo $this->lang->line('montantreporter'); ?>
                                        </th>
                                        <th class="ac">
                                            <input type="checkbox" onchange="check_uncheck_all(this)" value="" />
                                        </th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
        <div class="panel-footer ar">
            <button onclick="conf_save_reinscription()" type="button" class="btn btn-primary"><i class="fa fa-save"></i> <?php echo $this->lang->line('save'); ?></button>
        </div>
    </form>
</div>
<script type="text/javascript">

    jQuery(document).ready(function ($) {
        if (!skipreadyfunction) {
            var oTable = $("#dt_lst_etudiant").DataTable({
                "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
                "iDisplayLength": 1000,
                "aLengthMenu": [1000, 2000],
                "order": [[1, "asc"]]
            });
        }
        $("#frm_reinscription_auto select").select2({allowClear: true});
        clear_menu_errors();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
    });

    skipreadyfunction = true;

    function set_moyenne_passage() {
        $('#moyenne_passage').val($("#dernierclasse option:selected").attr('data-moyennepassage'));
        clear_dt();
    }

    function filter_etudiant_by_moyenne(me) {
        if ($(me).is(':checked')) {
            $('#dt_lst_etudiant .etudiant').each(function () {
                if (($(this).attr('data-moyenne') * 1) >= ($('#moyenne_passage').val() * 1)) {
                    $(this).prop('checked', true);
                } else {
                    $(this).prop('checked', false);
                    $(this).parents('tr').addClass('hide');
                }
            });
        } else {
            $('#dt_lst_etudiant .etudiant').prop('checked', false);
            $('#dt_lst_etudiant .etudiant').each(function(){
                $(this).parents('tr').removeClass('hide');
            });
        }
    }

    function reins_clear_field() {
        $('#dernierclasse').select2('val', '');
        clear_dt()();
    }

    function clear_dt() {
        var oTable = $("#dt_lst_etudiant").dataTable();
        oTable.fnClearTable();
    }

    function load_lst_etudiant() {
        try {
            var oTable = $("#dt_lst_etudiant").dataTable();
            oTable.fnClearTable();
            if (!$("#tab_para_reins").validationEngine("validate")) {
                return 0;
            }
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>gestionetudiant/reinscription_auto_load_etudiant",
                data: {
                    annee_en_cours: $("#currentanneescholaire").val(),
                    filiere: $("#inscription_filiere").val(),
                    niveau: $('#inscription_niveau').val(),

                    annee_precedent: $('#dernieranneescholaire').val(),
                    old_filiere: $("#old_filiere").val(),
                    old_niveau: $('#old_niveau').val()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        var n = result.records.length, i = 0;
                        for (i = 0; i < n; i++) {
                            var a = oTable.fnAddData([
                                '<td>' + result.records[i].matricule + '</td>',
                                '<td>' + result.records[i].nompren + '</td>',
                                '<td><div class="ac width-100">' + result.records[i].moy_finale + '</div></td>',
                                '<td><div class="ar width-100"><input type="hidden" name="solde[]" value="' + result.records[i].solde + '" />' + result.records[i].solde + '</div></td>',
                                '<td><div class="width-100 ac"><input class="etudiant" data-moyenne="' + result.records[i].moy_finale + '" type="checkbox" name="etudiant[]" value="' + result.records[i].id + '" /></div></td>'
                            ]);
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }

    function check_uncheck_all(me) {
        if ($(me).is(':checked')) {
            $('#dt_lst_etudiant .etudiant').prop('checked', true);
        } else {
            $('#dt_lst_etudiant .etudiant').prop('checked', false);
        }
    }

    function conf_save_reinscription(option) {
        if (!$("#dt_lst_etudiant .etudiant").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }
//        if (!$('#frm_reinscription_auto').validationEngine("validate")) {
//            return 0;
//        }
        confirmbox('save_reinscription(' + option + ')');
    }

    function save_reinscription() {
        try {
            var frm_ = $("#frm_reinscription_auto");
            var _data = new FormData(frm_[0]);
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/reinscripiton_auto_save",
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
                        ajaxview('<?php echo base_url(); ?>home/index');
                    } else {
                        notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?>" + err, null, "error");
        }
    }


</script>


<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('gestion_etudiant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('inscription_peda'); ?></li>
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
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('inscription_peda'); ?>
    </h1>
    <form class="form-horizontal" id="form_ins_peda" name="form_ins_peda">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>gestionetudiant/inscription_pedagogique')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-xs-12 col-sm-12 col-md-7">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-sm-8 controls">
                                <select onchange="ins_peda_etud_mat_clear()" id="ins_peda_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-sm-8 controls">
                                <select onchange="ins_peda_etud_mat_clear()" id="ins_peda_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><a onclick="ins_peda_get_etudiant_list()" class="btn-link"><?php echo $this->lang->line('etudiant'); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-sm-8 controls">
                                <select onchange="ins_peda_get_etud_mat()" id="ins_peda_etudiant" name="etudiant" placeholder="<?php echo $this->lang->line("etudiant"); ?>" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-6">
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><span onclick="ins_peda_get_etud_mat()" class="btn-link"><i class="fa fa-search"></i> <?php echo $this->lang->line('liste_matiere'); ?> </span></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div onclick="ins_peda_get_etud_mat()" class="menu entypo-icon"> <i class="fa fa-search"></i></div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block;">
                <table id="dt_ins_peda_liste_matiere" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width:35%;"><?php echo $this->lang->line('matiere'); ?></th>
                            <th><?php echo $this->lang->line('ue'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('coef'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('vh'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('credit'); ?></th>
                            <th style="width:20px;"  class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <select onchange="ins_peda_display_mat_infos()" id="ins_peda_matiere" placeholder="<?php echo $this->lang->line("matiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </td>
                            <td><input disabled id="ins_peda_ue" class="ac validate[number, min[1]]" type="text" /></td>
                            <td><input disabled id="ins_peda_coef" class="ac validate[number, min[1]]" type="text" /></td>
                            <td><input disabled id="ins_peda_vh" class="ac validate[number]" type="text" /></td>
                            <td><input disabled id="ins_peda_credit" class="ac validate[number]" type="text" /></td>
                            <td class="ac">
                                <button type="button" onclick="conf_ins_peda_insert_mat()" class="btn btn-primary btn-sm"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="panel-footer ar">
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
        $("#form_ins_peda select").select2({allowClear: true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        var roleTable = $("#dt_ins_peda_liste_matiere").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 50,
            "aLengthMenu": [50, 1000]
        });
    });

    function ins_peda_display_mat_infos() {
        $('#ins_peda_ue').val($('#ins_peda_matiere option:selected').attr('data-ue'));
        $('#ins_peda_vh').val($('#ins_peda_matiere option:selected').attr('data-vh'));
        $('#ins_peda_coef').val($('#ins_peda_matiere option:selected').attr('data-coef'));
        $('#ins_peda_credit').val($('#ins_peda_matiere option:selected').attr('data-credit'));
    }

    function conf_ins_peda_insert_mat() {
        if (!$('#ins_peda_etudiant').val() > 0 || !$('#ins_peda_matiere').val() > 0 || $('#tr_' + $('#ins_peda_matiere').val()).length) {
            return 0;
        }
        confirmbox('ins_peda_insert_mat()');
    }

    function ins_peda_insert_mat() {
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    etudiant: $('#ins_peda_etudiant').val(),
                    matiere: $('#ins_peda_matiere').val(),
                    annee: '<?php echo $currentYear->id ?>'
                },
                url: "<?php echo base_url() ?>gestionetudiant/inscription_pedagogique_matiere_insert",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && $.trim(result.status) == 'success') {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        var oTable = $("#dt_ins_peda_liste_matiere").dataTable();
                        var a = oTable.fnAddData([
                            '<td>' + $("#ins_peda_matiere option:selected").text() + '</td>',
                            '<td>' + $("#ins_peda_ue").val() + '</td>',
                            '<td><div class="ac width-100">' + $("#ins_peda_coef").val() + '</div></td>',
                            '<td><div class="ac width-100">' + $("#ins_peda_vh").val() + '</div></td>',
                            '<td><div class="ac width-100">' + $("#ins_peda_credit").val() + '</div><td>',
                            '<td></td>'
                        ], 1);
                        $(oTable.fnGetNodes(a)).addClass('selected-row').attr("id", 'tr_' + $('#ins_peda_matiere').val());
                        $("#ins_peda_matiere").select2('val', '');
                    }
                }
            });
        } catch (err) {
        }
    }

    function ins_peda_etud_mat_clear() {
        $('#ins_peda_etudiant, #ins_peda_matiere').select2('val', '').empty();
        ins_peda_mat_clear();
    }

    function ins_peda_mat_clear() {
        var oTable = $("#dt_ins_peda_liste_matiere").DataTable();
        $("#dt_ins_peda_liste_matiere .selected-row").each(function () {
            oTable.row(this)
                    .remove()
                    .draw();
        });
    }

    function ins_peda_get_etudiant_list() {
        $('#ins_peda_etudiant,#ins_peda_matiere').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    filiere: $('#ins_peda_filiere').val(),
                    niveau: $('#ins_peda_niveau').val(),
                    annee: '<?php echo $currentYear->id ?>'
                },
                url: "<?php echo base_url() ?>gestionetudiant/inscription_pedagogique_get_etud_and_mat",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.etudiant.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option tel="' + result.etudiant[i].tel + '" email="' + result.etudiant[i].email + '"  value="' + result.etudiant[i].id + '">' + result.etudiant[i].matricule + ' | ' + result.etudiant[i].nompren + '</option>';
                        }
                        $('#ins_peda_etudiant').append(opt);

                        var n = result.matiere.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option data-ue="' + result.matiere[i].ue + '" data-coef="' + result.matiere[i].coefficient + '" data-vh="' + result.matiere[i].vh + '" data-credit="' + result.matiere[i].credit + '" value="' + result.matiere[i].id + '">' + result.matiere[i].code + ' | ' + result.matiere[i].description + '</option>';
                        }
                        $('#ins_peda_matiere').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function ins_peda_get_etud_mat() {
        try {
            var filiere = $("#ins_peda_filiere").val(),
                    niveau = $("#ins_peda_niveau").val(),
                    etudiant = $("#ins_peda_etudiant").val();
            if (!filiere > 0 || !niveau > 0 || !etudiant > 0) {
                return 0;
            }
            ins_peda_mat_clear();
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_pedagogique_matiere",
                type: "post",
                data: {
                    annee: '<?php echo $currentYear->id; ?>',
                    filiere: filiere,
                    niveau: niveau,
                    etudiant: etudiant,
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            var oTable = $("#dt_ins_peda_liste_matiere").dataTable();
                            for (i = 0; i < n; i++) {
                                var editable = (result.records[i].isUpdateable == '0') ? '' : '<button id="btn_del_mat_' + result.records[i].id + '" data-matiere="' + result.records[i].id + '" onclick="conf_ins_peda_delete_matiere(this)" class="btn btn-xs btn-danger" type="button"><i class="fa fa-trash-o"></i></button>';
                                var a = oTable.fnAddData([
                                    '<td>' + result.records[i].code + ' | ' + result.records[i].description + '</td>',
                                    '<td>' + result.records[i].ue + '</td>',
                                    '<td><div class="ac width-100">' + result.records[i].coefficient + '</div></td>',
                                    '<td><div class="ac width-100">' + result.records[i].vh + '</div></td>',
                                    '<td><div class="ac width-100">' + result.records[i].credit + '</div></td>',
                                    '<td><div class="ac width-100">' + editable + '</div></td>'
                                ]);
                                $(oTable.fnGetNodes(a)).addClass('selected-row').attr('id', 'tr_' + result.records[i].id);
                            }
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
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

    function conf_ins_peda_delete_matiere(me) {
        confirmbox('ins_peda_delete_matiere("' + $(me).attr('id') + '")');
    }

    function ins_peda_delete_matiere(me) {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>gestionetudiant/inscription_pedagogique_matiere_delete",
                type: "post",
                data: {
                    annee: '<?php echo $currentYear->id; ?>',
                    matiere: $('#' + me).attr('data-matiere'),
                    etudiant: $('#ins_peda_etudiant').val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            var oTable = $("#dt_ins_peda_liste_matiere").DataTable();
                            oTable.row($('#' + me).parents('tr'))
                                    .remove()
                                    .draw();
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "warning");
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




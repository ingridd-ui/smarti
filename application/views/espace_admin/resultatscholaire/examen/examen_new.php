<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('RESSCHOLA'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('newexamen'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('newexamen'); ?>
    </h1>
    <form class="form-horizontal" id="form_examen_new" name="form_examen_new">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resultatscholaire/examen_annuel_new')" > <i class="fa fa-refresh"></i> </div>
                </div>
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('codeexam'); ?></label>
                            <div class="col-md-7 controls">
                                <input id="examen_code" disabled="" type="text" value="<?php echo date('Y') ?>/">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('datedebut'); ?></label>
                            <div class="col-md-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="examen_datedebut" name="examen_datedebut" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-md-7 controls">
                                <select onchange="set_code_examen(this)" id="examen_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description", FALSE,'code'); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('pourcentage'); ?></label>
                            <div class="col-md-7 controls">
                                <input id="examen_pourcentage" class="validate[required]" type="text" value="50">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('datefin'); ?></label>
                            <div class="col-md-7 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="examen_datefin" name="examen_datefin" class="datepicker no-bd validate[required]" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-md-7 controls">
                                <select onchange="set_code_examen(this)" id="examen_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><span onclick="examen_get_matiere()" class="btn-link"><i class="fa fa-search"></i> <?php echo $this->lang->line('listermatierefilandni'); ?> </span></h3>
                <div class="vd_panel-menu">
                    <div onclick="examen_get_matiere()" class="menu entypo-icon"> <i class="fa fa-search"></i></div>
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                </div>
            </div>
            <div class="panel-body table-responsive" style="display: block; padding: 10px 0;">
                <table id="dt_examen_matiere" class="table table-hover">
                    <thead>
                        <tr>
                            <th><?php echo $this->lang->line('code'); ?></th>
                            <th><?php echo $this->lang->line('libelle'); ?></th>
                            <th style="width:100px;" class="ac"><?php echo $this->lang->line('coefficient'); ?></th>
                            <th style="width:20px;"  class="ac"><input disabled type="checkbox" /></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div class="panel-footer ar">
                    <button type="button" onclick="conf_save_examen()" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#form_examen_new select").select2({allowClear: true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        var roleTable = $("#dt_examen_matiere").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 50,
            "aLengthMenu": [50, 1000]
        });
    });
    
    function set_code_examen(){
        var code = '<?php echo date('Y') ?>/' + $('#examen_filiere option:selected').attr('data-code') + '/' + $('#examen_niveau option:selected').text();
        $('#examen_code').val(code);
        clear_examen_field();
    }
    
    function clear_examen_field() {
        var oTable = $("#dt_examen_matiere").dataTable();
        oTable.fnClearTable();
    }


    function examen_get_matiere() {
        var oTable = $("#dt_examen_matiere").dataTable();
        oTable.fnClearTable();
        try {
            var filiere = $("#examen_filiere").val(), niveau = $("#examen_niveau").val();
            if (!filiere > 0 || !niveau > 0 ) {
                return 0;
            }
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/matiere_examen_by_filiere_niveau",
                type: "post",
                data: {
                    filiere: filiere,
                    niveau: niveau
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            var n = result.records.length, i = 0;
                            var oTable = $("#dt_examen_matiere").dataTable();
                            for (i = 0; i < n; i++) {
                                var a = oTable.fnAddData([
                                    '<td>' + result.records[i].code + '</td>',
                                    '<td>' + result.records[i].description + '</td>',
                                    '<td><input disabled type="text" class="coefficient ac" value="' + result.records[i].coefficient + '"/></td>',
                                    '<td><div class="ac width-100"><input value="'+ result.records[i].id +'" onchange="exament_activate_matiere(this)" type="checkbox" /></div></td>'
                                ]);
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

    function exament_activate_matiere(me) {
        var tr = $(me).parents('tr');
        if ($(me).is(":checked")) {
            $(tr).find(".coefficient").prop('disabled', false).addClass('matiere_selected');
        } else {
            $(tr).find(".coefficient").prop('disabled', true).removeClass('matiere_selected');
        }
    }

    function examen_get_selected_matiere() {
        var mat = '[', firstime = true;
        var oTable = $("#dt_examen_matiere").DataTable();
        $(oTable.rows().nodes()).find(':checkbox').each(function () {
            if ($(this).is(":checked")) {
                var str = '';
                if (firstime) {
                    firstime = false;
                    str = ''
                } else {
                    firstime = false;
                    str = ','
                }
                var tr = $(this).parents('tr');
                var id = $(this).val();
                var coef = $(tr).find('.coefficient').val();
                mat += str + '{"id":"' + id + '","coef":"' + coef + '"}';
            }
        });
        mat += ']';
        return mat;
    }

    function conf_save_examen() {
        if ($("#form_examen_new").validationEngine("validate") && $('#dt_examen_matiere .matiere_selected').length) {
            confirmbox("save_examen()");
        }    
    }

    function save_examen() {
        try {
            wait();
            $.ajax({
                url: "<?php echo base_url(); ?>resultatscholaire/examen_annuel_save",
                type: "post",
                data: {
                    annee: '<?php echo $currentYear->id ?>',
                    filiere: $("#examen_filiere").val(),
                    niveau: $("#examen_niveau").val(),
                    datedebut: $("#examen_datedebut").val(),
                    datefin: $("#examen_datefin").val(),
                    pourcentage: $("#examen_pourcentage").val(),
                    code: $("#examen_code").val(),
                    matiere: examen_get_selected_matiere()
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resultatscholaire/liste_examen')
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




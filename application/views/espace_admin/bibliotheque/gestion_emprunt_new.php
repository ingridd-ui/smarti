<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>facturation/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionemprunt'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('newemprunt'); ?></li>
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
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newemprunt'); ?>
    </h1>
    <form class="form-horizontal" id="form_gen_emprunt">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/emprunt_new')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numemprunt'); ?></label>
                            <div class="col-md-8 controls">
                                <input style="width:40%;" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                                <input id="gen_emprunt_formNo" name="gen_formno" style="width:58%;" class="validate[maxSize[16]]" type="text" value="/EE/<?php echo date('Y') ?>"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateemprunt'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="gen_dateemprunt"  class="validate[required] datepicker no-bd" type="text" value="<?php echo date('d/m/Y') ?>" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateretourprevu'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input id="gen_dateretourprevu" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea id="gen_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[128]]"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("anneescholaire"); ?></label>
                            <div class="col-md-8 controls">
                                <select id="gen_anneescholaire" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                                    <?php $rsAnnee->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("filiere"); ?></label>
                            <div class="col-md-8 controls">
                                <select id="gen_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("niveau"); ?></label>
                            <div class="col-md-8 controls">
                                <select id="gen_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("matricule"); ?></label>
                            <div class="col-md-8 controls">
                                <input placeholder="<?php echo $this->lang->line("matricule"); ?>" type="text" id="gen_matricule" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><a onclick="gen_get_etudiant()" class="btn-link"><?php echo $this->lang->line('etudiant'); ?> <i class="fa fa-search"></i></a></label>
                            <div class="col-md-8 controls">
                                <select id="gen_etudiant" name="etudiant" placeholder="<?php echo $this->lang->line("etudiant"); ?>" class="validate[required] width-100">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('livreempruntes'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="gen_display_add_row()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block;">
                <table id="dt_gen_emprunt_detail" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="min-width:200px;"><?php echo $this->lang->line('livre'); ?></th>
                            <th><?php echo $this->lang->line('auteurs'); ?></th>
                            <th><?php echo $this->lang->line('emplacement'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="gen_tr_add_row" >
                            <td>
                                <select onchange="gen_display_livre_details(this)" id="gen_livre"  placeholder="<?php echo $this->lang->line("livre"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsLivre->getSelectOption("livre", FALSE, array('titre','reference','emplacement')); ?>
                                </select>
                            </td>
                            <td>
                                <input id="gen_titre" disabled type="text" placeholder="<?php echo $this->lang->line('titre'); ?>"/>
                            </td>
                            <td>
                                <input id="gen_emplacement" disabled  type="text" placeholder="<?php echo $this->lang->line('emplacement'); ?>"/>
                            </td>
                            <td class="ac">
                                <button type="button" onclick="gen_insert_row()" class="btn btn-xs btn-primary"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/gestion_emprunt')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="gen_emprunt_conf_save(0)" class="btn btn-info"><?php echo $this->lang->line('save'); ?></button>
                    <button type="button" onclick="gen_emprunt_conf_save(1)" class="btn btn-primary"><?php echo $this->lang->line('saveandconf'); ?></button>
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
        $("#form_gen_emprunt select").select2({allowClear: true});
        $("#gen_livre").select2({allowClear: true, minimumInputLength: 2});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_gen_emprunt_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100, 200, 1000]
        });

    });
    
    function gen_display_livre_details(){
        $('#gen_titre').val( $("#gen_livre option:selected").attr('data-auteurs'));
        $('#gen_emplacement').val( $("#gen_livre option:selected").attr('data-emplacement'));
    }
    
    function gen_get_etudiant() {
        $('#gen_etudiant').select2('val', '').empty();
        wait();
        try {
            $.ajax({
                type: "POST",
                data: {
                    matricule: $('#gen_matricule').val(),
                    filiere: $('#gen_filiere').val(),
                    niveau: $('#gen_niveau').val(),
                    annee: $('#gen_anneescholaire').val()
                },
                url: "<?php echo base_url() ?>bibliotheque/etudiant_get_list",
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result) {
                        var n = result.records.length;
                        var i = 0;
                        var opt = '<option value=""></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option tel="' + result.records[i].tel + '" email="' + result.records[i].email + '"  value="' + result.records[i].id + '">' + result.records[i].matricule + ' | ' + result.records[i].nompren + '</option>';
                        }
                        $('#gen_etudiant').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function gen_insert_row() {
        if(!$('#gen_livre').validationEngine("validate")){
            return 0;
        }
        var tr = 'tr_' + $("#gen_livre").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('row_exist'); ?>", null, "warning");
            return 0;
        }
        var oTable = $("#dt_gen_emprunt_detail").dataTable();
        var a = oTable.fnAddData([
            '<td>' + $("#gen_livre option:selected").attr('data-reference') + '</td>',
            '<td>' + $("#gen_livre option:selected").attr('data-titre') + '</td>',
            '<td>' + $("#gen_livre option:selected").attr('data-emplacement') + '</td>',
            '<td><div class="ac width-100"><button onclick="gen_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr).attr("data-livre", $("#gen_livre").val()).addClass("emprunt-row");
        gen_hide_add_row();
    }

    function gen_display_add_row() {
        $("#gen_tr_add_row").fadeIn().removeClass("hide");
        $("#gen_tr_add_row input").val("");
        var oTable = $("#dt_gen_emprunt_detail").dataTable();
        oTable.fnPageChange(0);
    }

    function gen_hide_add_row() {
        //$("#gen_tr_add_row").fadeOut().addClass("hide");
    }

    function gen_delete_row(me) {
        var oTable = $("#dt_gen_emprunt_detail").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
    }

    function gen_emprunt_get_detail() {
        var rows = '[', firstime = true;
        $("#dt_gen_emprunt_detail .emprunt-row").each(function () {
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            rows += str + '{"livre":"' + $(this).attr("data-livre") + '"}';
        });
        return rows + ']';
    }

    function gen_emprunt_conf_save(option) {
        if (!$("#dt_gen_emprunt_detail .emprunt-row").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }

        if (!$('#form_gen_emprunt').validationEngine("validate")) {
            return 0;
        }

        confirmbox('gen_emprunt_save(' + option + ')');
    }

    function gen_emprunt_save(option) {
        wait();
        $.ajax({
            type: "POST",
            data: {
                isConfirmed: option,
                dateEmprunt: $("#gen_dateemprunt").val(),
                dateRetourprevu: $("#gen_dateretourprevu").val(),
                formNo: $("#gen_emprunt_formNo").val(),
                remarque: $("#gen_remarque").val(),
                etudiant: $("#gen_etudiant").val(),
                detail: gen_emprunt_get_detail()
            },
            url: "<?php echo base_url() . "bibliotheque/emprunt_save"; ?>",
            success: function (data) {
                unwait();
                result = isjson(data);
                if (result) {
                    switch ($.trim(result.status)) {
                        case "success":
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>bibliotheque/gestion_emprunt');
                            break;
                        default :
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                            break;
                    }
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
    }

</script>




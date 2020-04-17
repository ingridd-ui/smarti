<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:"><span class="fa fa-home"></span> <?php echo $this->lang->line('home'); ?></a> </li>
            <li><a href="javascript:"><?php echo $this->lang->line('generalite'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('matiere'); ?></li>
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
        <i class="fa fa-plus-square"></i> <?php echo $this->lang->line('newmat'); ?>
    </h1>
    <form class="form-horizontal" id="form_matiere" name="form_matiere">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>generalite/matiere_new')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-xs-12 col-sm-12 col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                            <div class="col-sm-8 controls">
                                <select id="matiere_filiere" name="filiere" placeholder="<?php echo $this->lang->line("filiere"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsfiliere->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                            <div class="col-sm-8 controls">
                                <select id="matiere_niveau" name="niveau" placeholder="<?php echo $this->lang->line("niveau"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsniveau->getSelectOption("description"); ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periode'); ?></label>
                            <div class="col-sm-8 controls">
                                <select id="matiere_periode" name="periode" placeholder="<?php echo $this->lang->line("periode"); ?>" class="validate[required] width-100">
                                    <option></option>
                                    <?php $rsperiode->getSelectOption("description", false, array('idNiveau')); ?>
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
                <h3 class="panel-title"><?php echo $this->lang->line('liste_matiere'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block;">
                <table id="dt_matiere_liste" class="table table-hover">
                    <thead>
                        <tr>
                            <th class="ac" style="width:60px;"><?php echo $this->lang->line('code'); ?></th>
                            <th><?php echo $this->lang->line('description'); ?></th>
                            <th><?php echo $this->lang->line('ue'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('coef'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('vh'); ?></th>
                            <th style="width:40px;" class="ac"><?php echo $this->lang->line('credit'); ?></th>
                            <th style="width:20px;"  class="ac"><?php echo $this->lang->line('action'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input id="code_matiere" class="ac validate[required,funcCall[matiere_validate_code], maxSize[16]]" type="text" /></td>
                            <td><input id="matiere_description" type="text" class="validate[required, maxSize[64]]" /></td>
                            <td>
                                <select id="matiere_ue" style="width: 80%" class="validate[required]" placeholder="<?php echo $this->lang->line('ue'); ?>">
                                    <option></option>
                                    <?php $rsue->getSelectOption("description"); ?>
                                </select>
                                <div style="width:8% !important;" class="btn-group">
                                    <button type="button" class="btn btn-primary dropdown-toggle btn-sm" data-toggle="dropdown">
                                        <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu" role="menu">
                                        <li><a  onclick="matiere_ue_new()" href="javascript:"><i class="fa fa-plus"></i> <?php echo $this->lang->line('new'); ?></a></li>

                                        <li><a onclick="matiere_refresh_ue()" href="javascript:"><i class="fa fa-refresh"></i> <?php echo $this->lang->line('refresh'); ?></a></li>
                                    </ul>
                                </div>
                            </td>
                            <td><input id="matiere_coef" class="ac validate[number, min[1]]" type="text" /></td>
                            <td><input id="matiere_vh" class="ac validate[number]" type="text" /></td>
                            <td><input id="matiere_credit" class="ac validate[number]" type="text" /></td>
                            <td class="ac">
                                <button type="button" onclick="matiere_insert_row()" class="btn btn-primary btn-sm"><i class="fa fa-check"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>

        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-body" style="margin:0; padding: 10px 0 0 0;">
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>generalite/matiere_list')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="conf_save_matiere()" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#form_matiere select").select2({allowClear: true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });
        var roleTable = $("#dt_matiere_liste").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 50,
            "aLengthMenu": [50]
        });
    });
    
    function matiere_ue_new() {
        ajaxpopupform("<?php echo base_url(); ?>generalite/ue_new", false, false, "me");
    }

    function matiere_refresh_ue() {
        try {
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>generalite/ue_get_all",
                success: function (data) {
                    result = isjson(data);
                    if (result) {
                        var n = result.records.length;
                        var i = 0;
                        var opt = '<option value=""><?php echo $this->lang->line("none"); ?></option>';
                        for (i = 0; i < n; i++) {
                            opt = opt + '<option  value="' + result.records[i].id + '">' + result.records[i].description + '</option>';
                        }
                        $('#matiere_ue').empty();
                        $('#matiere_ue').append(opt);
                    }
                }
            });
        } catch (err) {
        }
    }

    function matiere_insert_row() {
        var tr = 'tr_' + $("#code_matiere").val();
        if ($("#" + tr).length) {
            notify("<?php echo $this->lang->line('validate_dupplicate'); ?>", null, "warning");
            return 0;
        }
        if (!$('#code_matiere').validationEngine("validate") || !$('#matiere_description').validationEngine("validate") || !$('#matiere_ue').validationEngine("validate") || !$('#matiere_coef').validationEngine("validate") || !$('#matiere_vh').validationEngine("validate")) {
            return 0;
        }
        var oTable = $("#dt_matiere_liste").dataTable();

        var a = oTable.fnAddData([
            '<td><input name="code[]" type="hidden" value="' + $("#code_matiere").val() + '" /><div class="ac width-100">' + $("#code_matiere").val() + '</div></td>',
            '<td><input name="description[]" type="hidden" value="' + $("#matiere_description").val() + '" />' + $("#matiere_description").val() + '</td>',
            '<td><input name="ue[]" type="hidden" value="' + $("#matiere_ue").val() + '"/>' + $("#matiere_ue option:selected").text() + '</td>',
            '<td><input name="coef[]" type="hidden" value="' + $("#matiere_coef").val() + '" />' + $("#matiere_coef").val() + '</td>',
            '<td><input name="vh[]" type="hidden" value="' + $("#matiere_vh").val() + '" />' + $("#matiere_vh").val() + '</td>',
            '<td><input name="credit[]" type="hidden" value="' + $("#matiere_credit").val() + '" />' + $("#matiere_credit").val() + '</td>',
            '<td><div class="ac width-100"><button onclick="matiere_delete_row(this)" type="button" class="btn btn-warning btn-xs"><i class="fa fa-times"></i></button></div></td>'
        ], 1);
        $(oTable.fnGetNodes(a)).attr("id", tr);
    }

   
    function matiere_delete_row(me) {
        var oTable = $("#dt_matiere_liste").DataTable();
        oTable.row($(me).parents("tr"))
                .remove()
                .draw();
    }

    function matiere_ajax_validate_code() {
        var re = "";
        $.ajax({
            type: "POST",
            async: false,
            data: {
                target: "<?php echo md5('matiere') ?>",
                value: $("#code_matiere").val()
            },
            url: "<?php echo base_url() . 'generalite/validateDescription'; ?>",
            success: function (data) {
                result = isjson(data);
                if (result) {
                    re = $.trim(result.status);
                } else {
                    notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                }
            }
        });
        return re;
    }

    function matiere_validate_code() {
        if (matiere_ajax_validate_code() == "exist") {
            return "<?php echo $this->lang->line('validate_dupplicate'); ?>";
        }
    }
    
    function conf_save_matiere(me) {
        if (!$('#matiere_filiere').validationEngine("validate") || !$('#matiere_niveau').validationEngine("validate") || !$('#matiere_periode').validationEngine("validate")){
            return 0;
        }
        confirmbox('save_matiere()');
    }

    function save_matiere(me) {
        var myform = $("#form_matiere");
        wait();
        try {
            $.ajax({
                url: "<?php echo base_url(); ?>generalite/matiere_save",
                type: "post",
                async: false,
                data: new FormData(myform[0]),
                processData: false,
                contentType: false,
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result && $.trim(result.status) == "success") {
                        ajaxview('<?php echo base_url() ?>generalite/matiere_list');
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            alert(err);
            unwait();
        }
    }

</script>




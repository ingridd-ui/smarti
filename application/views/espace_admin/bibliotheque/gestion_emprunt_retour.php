<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>facturation/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('bibliotheque'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionemprunt'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('retour'); ?></li>
        </ul>
        <div class="vd_panel-menu hidden-sm hidden-xs" data-intro="<strong>Expand Control</strong><br/>To expand content page horizontally, vertically, or Both. If you just need one button just simply remove the other button code." data-step=5  data-position="left">
            <div data-action="remove-navbar" onclick="koriss_removeNavbar()" data-original-title="Remove Navigation Bar Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-navbar-button menu"> <i class="fa fa-arrows-h"></i> </div>
            <div data-action="remove-header" onclick="koriss_removeHeader()" data-original-title="Remove Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="remove-header-button menu"> <i class="fa fa-arrows-v"></i> </div>
            <div data-action="fullscreen" onclick="koriss_fullscreen()" data-original-title="Remove Navigation Bar and Top Menu Toggle" data-toggle="tooltip" data-placement="bottom" class="fullscreen-button menu"> <i class="glyphicon glyphicon-fullscreen"></i> </div>
        </div>
    </div>
</div><!-- header end -->

<div id="main_content_movement_stock" class="vd_content-section clearfix"> <!-- Main content start -->
    <form class="form-horizontal" id="form_ger_emprunt">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick='ajaxview("<?php echo base_url(); ?>bibliotheque/emprunt_retour", null, "id=<?php echo $emprunt->id ?>")' > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('numemprunt'); ?></label>
                            <div class="col-md-8 controls">
                                <input value="<?php echo $emprunt->numemprunt ?>" type="text" disabled="" placeholder="<?php echo $this->lang->line('autogene'); ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateemprunt'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input disabled id="ger_dateemprunt"  class="validate[required] datepicker no-bd" type="text" value="<?php echo gl_format_date($emprunt->dateEmprunt) ?>" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('dateretourprevu'); ?></label>
                            <div class="col-md-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input disabled id="ger_dateretourprevu" class="validate[required] datepicker no-bd" type="text" value="<?php echo gl_format_date($emprunt->dateRetour) ?>" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-md-8 controls">
                                <textarea id="ger_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[128]]"><?php echo $emprunt->remarque; ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-md-12 col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("matricule"); ?></label>
                            <div class="col-md-8 controls">
                                <input type="text" disabled value="<?php echo $emprunt->matricule; ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("nompren"); ?></label>
                            <div class="col-md-8 controls">
                                <input type="text" disabled value="<?php echo $emprunt->nompren; ?>" />
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label"><?php echo $this->lang->line("tel"); ?></label>
                            <div class="col-md-8 controls">
                                <input type="text" disabled value="<?php echo $emprunt->tel; ?>" />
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
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body table-responsive" style="display: block;">
                <table id="dt_ger_emprunt_detail" class="table table-hover">
                    <thead>
                        <tr>
                            <th><?php echo $this->lang->line('reference'); ?></th>
                            <th><?php echo $this->lang->line('titre'); ?></th>
                            <th><?php echo $this->lang->line('emplacement'); ?></th>
                            <th style="width:150px;"><?php echo $this->lang->line('dateretour'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if($emprunt_livre){
                                foreach ($emprunt_livre as $row) {
                        ?>
                        <tr class="emprunt-row" data-retourner='<?php echo (is_null($row->dateRetour)) ? 'non':'oui' ?>' data-livre='<?php echo $row->idLivre ?>' id="tr_<?php echo $row->idLivre ?>">
                            <td><?php echo $row->reference ?></td>
                            <td><?php echo $row->titre ?></td>
                            <td><?php echo $row->emplacement ?></td>
                            <td>
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input class="dateretour validate[required] datepicker no-bd" type="text" value="<?php echo gl_format_date($row->dateRetour) ?>" placeholder="dd/mm/yyyy">
                                </div>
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
                <div class="panel-footer ar">
                    <button type="button" onclick="ajaxview('<?php echo base_url(); ?>bibliotheque/gestion_emprunt')" class="btn btn-default fl"><?php echo $this->lang->line('backtolist'); ?></button>
                    <button type="button" onclick="ger_emprunt_conf_retour(1)" class="btn btn-primary"><?php echo $this->lang->line('save'); ?></button>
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
        $("#form_ger_emprunt select").select2({allowClear: true});
        clear_select2error();
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#dt_ger_emprunt_detail").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 200,
            "aLengthMenu": [100, 200, 1000]
        });

    });

    function ger_emprunt_get_detail() {
        var rows = '[', firstime = true;
        $("#dt_ger_emprunt_detail .emprunt-row").each(function () {
            var str = '';
            if (firstime) {
                firstime = false;
                str = ''
            } else {
                firstime = false;
                str = ','
            }
            rows += str + '{"livre":"' + $(this).attr("data-livre") + '", "date_retour":"'+ $(this).find('.dateretour').val() +'", "retourner":"'+ $(this).attr("data-retourner") +'"}';
        });
        return rows + ']';
    }

    function ger_emprunt_conf_retour() {
        if (!$("#dt_ger_emprunt_detail .emprunt-row").length) {
            notify("<?php echo $this->lang->line('add_or_select_row'); ?>", null, "warning");
            return 0;
        }
        confirmbox('ger_emprunt_retour()');
    }

    function ger_emprunt_retour() {
        wait();
        $.ajax({
            type: "POST",
            data: {
                id:'<?php echo $emprunt->id ?>',
                remarque: $("#ger_remarque").val(),
                detail: ger_emprunt_get_detail()
            },
            url: "<?php echo base_url() . "bibliotheque/emprunt_retour_save"; ?>",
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




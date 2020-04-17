<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionenseignant'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('paievac'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('paievac'); ?>
    </h1>
    <form class="form-horizontal" id="form_enseignant_list">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_autogen')" > <i class="fa fa-refresh"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="panel-body" style="display: block;">
                <div style="margin:0;" class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periodefrom'); ?></label>
                            <div class="col-sm-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo date('01/m/Y') ?>" id="sal_periode_from" name="sal_periode_from" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('periode_to'); ?></label>
                            <div class="col-sm-8 controls">
                                <div class="input-group input-border"> 
                                    <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                                    <input value="<?php echo date('t/m/Y') ?>" id="sal_periode_to" name="sal_periode_to" class="validate[required] datepicker no-bd" type="text" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('tauxiuts'); ?></label>
                            <div class="col-sm-8 controls">
                                <div class="input-group">
                                    <input id="tauxiuts" value="<?php echo $iuts; ?>" type="text" class="form-control">
                                    <span class="input-group-addon">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-sm-8 controls">
                                <textarea id="sal_remarque" name="sal_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[128]]"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('checkedenseignantconcerned'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="enseignant_rec_datatable">
                    <thead>
                        <tr>
                            <th style="min-width:25%;"><?php echo $this->lang->line('matiere'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('volumehoraireprevu'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('nbreheureabs'); ?></th>
                            <th class="ac"><?php echo $this->lang->line('totalheureappli'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('tarifhoraire'); ?></th>
                            <th class="ar"><?php echo $this->lang->line('mntbrut'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $n = 0;
                        $preview_row = FALSE;
                        if ($dataset) {
                            $nompren = '';
                            $isFirst = TRUE;
                            foreach ($dataset as $row) {
                                if ($nompren !== $row->nompren) {
                                    if (!$isFirst) {
                                        ?>
                                        <tr class="warning">
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('basesalary'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar basesalary_<?php echo $preview_row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('iuts'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar iuts_<?php echo $preview_row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('salairenet'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar salairenet_<?php echo $preview_row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php
                                    }
                                    $nompren = $row->nompren;
                                    $isFirst = FALSE;
                                    $preview_row = $row;
                                    ?>
                                    <tr>
                                        <td colspan="5"><span class="nompren"><?php echo $row->nompren; ?></span></td>
                                        <td class="ac enseignant-row"><input onchange="activate_or_unactivate_enseignant_row(this)" data-enseignant='<?php echo $row->idProf ?>' type="checkbox"/></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <tr>
                                    <td class="enseignant-<?php echo $row->idProf ?> matiere" style="padding-left:40px;"><?php echo $row->matiere; ?></td>
                                    <td><input  class="ac vh_<?php echo $row->idProf ?>" disabled value="<?php echo $row->vh ?>" type="text" /></td>
                                    <td><input onkeyup="calcul_heure_applicable(this)" data-enseignant='<?php echo $row->idProf ?>' placeholder="0" class="ac enseignant-<?php echo $row->idProf ?> heure-abs" disabled  type="text" /></td>
                                    <td><input onkeyup="calcul_iuts_sb_net(this)" data-enseignant='<?php echo $row->idProf ?>' class="ac enseignant-<?php echo $row->idProf ?> vha_<?php echo $row->idProf ?>" disabled value="<?php echo $row->vh ?>" type="text" /></td>
                                    <td><input onkeyup="calcul_iuts_sb_net(this)" data-enseignant='<?php echo $row->idProf ?>' class="ar enseignant-<?php echo $row->idProf ?> taux_<?php echo $row->idProf ?>" disabled value="<?php echo gl_format_number($row->taux) ?>" type="text" /></td>
                                    <td><input class="ar montant_brut_<?php echo $row->idProf ?>" disabled value="<?php echo gl_format_number($row->vh * $row->taux) ?>" type="text" /></td>
                                </tr>

                                <?php
                                
                                
                            }
                            ?>
                                <tr class="warning">
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('basesalary'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar basesalary_<?php echo $row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('iuts'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar iuts_<?php echo $row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                            <td colspan="2" class="ar" >
                                                <div class="col-md-12 ar">
                                                    <label class="control-label"><?php echo $this->lang->line('salairenet'); ?></label>
                                                    <div class="controls">
                                                        <input disabled class="ar salairenet_<?php echo $row->idProf ?>" type="text" placeholder="0,00">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                            <?php
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel-footer ar">
            <button onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul');" type="button"  class="btn btn-sm btn-primary fl"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('precedent'); ?></button>
            <button onclick="conf_enseignant_auto_gen()" type="button"  class="btn btn-sm btn-primary"> <i class="fa fa-magic"></i> <?php echo $this->lang->line('autogen'); ?></button>
        </div>
    </form>
</div> <!-- Main content end -->

<style type="text/css">
    .nompren{
        font-weight: 500;
        font-size: 20px;
    }
    .vd_content-section .row {
        margin-bottom: 5px;
    }
    .list-group-item .form-group{
        margin-bottom: 0;
    }
</style>
<script type="text/javascript">
    $(document).ready(function () {
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

//        var roleTable = $("#enseignant_rec_datatable").DataTable({
//            "language": {"url": "<?php echo base_url(); ?>public/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
//            "iDisplayLength": 5,
//            "aLengthMenu": [5, 10, 15, 20, 25, 50]
//        });

    });



    function autogen_select_or_unselect_all(me) {
        if ($(me).is(':checked')) {
            $('#enseignant_rec_datatable .enseignant').prop('checked', true).addClass('selected-row');
        } else {
            $('#enseignant_rec_datatable .enseignant').prop('checked', false).removeClass('selected-row');
        }
    }

    function autogen_check_or_uncheck(me) {
        if ($(me).is(':checked')) {
            $(me).addClass('selected-row');
        } else {
            $(me).removeClass('selected-row');
        }
    }

    function conf_enseignant_auto_gen() {
        if (!$("#form_enseignant_list").validationEngine("validate")) {
            return 0;
        }
        if (!$("#enseignant_rec_datatable .selected-enseignant").length) {
            notify("<?php echo $this->lang->line('noneselectedrow'); ?>", null, "error");
            return false;
        }
        confirmbox("enseignant_auto_gen()");
    }

    function enseignant_auto_gen() {
        try {
            wait('body', 60);
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/salaire_enseignant_generate",
                type: "post",
                data: {
                    datedebut: $('#sal_periode_from').val(),
                    datefin: $('#sal_periode_to').val(),
                    remarque: $('#sal_remarque').val(),
                    enseignant: get_selected_enseignant()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_vacataire_calcul');
                        } else {
                            notify("<?php echo $this->lang->line('jsfailend'); ?>", null, "error");
                        }
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "error");
                    }
                }
            });
        } catch (err) {
            notify("<?php echo $this->lang->line('jsserverencountererror'); ?> : " + err, null, "error");
        }
    }

    function activate_or_unactivate_enseignant_row(me) {
        if ($(me).is(':checked')) {
            $(me).addClass('selected-enseignant');
            $('.enseignant-' + $(me).attr('data-enseignant')).prop('disabled', false);
            calcul_iuts_sb_net(me);
        } else {
            $('.enseignant-' + $(me).attr('data-enseignant')).prop('disabled', true);
            $(me).removeClass('selected-enseignant');
        }
    }

    function calcul_iuts_sb_net(me) {
        p = $(me).attr('data-enseignant');
        tr = $(me).parents('tr');
        mnt = accounting.unformat($(tr).find('.vha_' + p).val())* accounting.unformat($(tr).find('.taux_' + p).val());
        total_mnt = 0;
        $(tr).find('.montant_brut_'+p).val(accounting.formatNumber(mnt,2));
        
        $('.montant_brut_'+p).each(function(){
            total_mnt += accounting.unformat($(this).val());
        });
        
        iuts = total_mnt * accounting.unformat($('#tauxiuts').val()) / 100;
        $('.basesalary_' + p).val(accounting.formatNumber(total_mnt, 2));
        $('.iuts_' + p).val(accounting.formatNumber(iuts, 2));
        $('.salairenet_' + p).val(accounting.formatNumber(total_mnt - iuts, 2));
        
    }
    
    function calcul_heure_applicable(me){
        p = $(me).attr('data-enseignant');
        tr = $(me).parents('tr');
        $(tr).find('.vha_' + p).val(accounting.unformat($(tr).find('.vh_' + p).val()) - accounting.unformat($(me).val()));
        calcul_iuts_sb_net(me);
    }
    
    function get_selected_enseignant(){
        var firstime = true, element = '[' , str ='';
        $("#enseignant_rec_datatable .selected-enseignant").each(function () {
            tr = $(this).parents('tr');
            if (!firstime) {
                str = ',';
            } else {
                firstime = false;
            }
            enseignant = $(this).attr("data-enseignant");
            sb = accounting.unformat($('.basesalary_'+enseignant).val());
            iuts = accounting.unformat($('.iuts_'+enseignant).val());
            net = accounting.unformat($('.salairenet_'+enseignant).val());
            element += str + '{"enseignant":"' + enseignant + '","sb":"' + sb + '","iuts":"' + iuts + '","net":"' + net + '"}'
        });
        element += ']';
        return element;
    }
    
    


</script>




<div class="vd_head-section clearfix"><!-- header start -->
    <div class="vd_panel-header">
        <ul class="breadcrumb">
            <li><a href="javascript:" onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/home')"><span class="fa fa-home"></span> <?php echo $this->lang->line('HR'); ?></a> </li>
            <li><a href="javascript:" onclick=""><span class="fa fa-tasks"></span> <?php echo $this->lang->line('gestionstaff'); ?></a> </li>
            <li class="active"><span class="fa fa-play"></span>  <?php echo $this->lang->line('employe'); ?></li>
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
        <i class="fa fa-bars"></i> <?php echo $this->lang->line('calculform'); ?>
    </h1>
    <form class="form-horizontal" id="form_employe_list">
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('generalite'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu  entypo-icon forbiden" > <i class="fa fa-gear"></i> </div>
                    <div  class="menu entypo-icon"  onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_emploee_autogen')" > <i class="fa fa-refresh"></i> </div>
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
                            <label class="col-sm-4 control-label"><?php echo $this->lang->line('remarque'); ?></label>
                            <div class="col-sm-8 controls">
                                <textarea id="sal_remarque" name="sal_remarque" placeholder="<?php echo $this->lang->line('remarque'); ?>" class="validate[maxSize[128]]"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">

                    </div>
                </div>
            </div>
        </div>
        <div class="panel widget light-widget panel-bd-top">
            <div class="panel-heading bordered">
                <h3 class="panel-title"><?php echo $this->lang->line('selectemplcon'); ?></h3>
                <div class="vd_panel-menu">
                    <div class="menu entypo-icon" onclick="min_max(this)" > <i class="fa fa-chevron-down"></i> </div>
                    <div class="menu entypo-icon forbiden"> <i class="fa fa-gear"></i> </div>
                    <div onclick="display_tr_add_stock()" class="menu entypo-icon"> <i class="fa fa-plus"></i> </div>
                </div>
                <!-- vd_panel-menu --> 
            </div>
            <div style="padding-top:10px;" class="table-responsive">
                <table class="table table-hover" id="staff_rec_datatable">
                    <thead>
                        <tr>
                            <th class="ac" style="max-width:30px;">#</th>
                            <th><?php echo $this->lang->line('firstname') . " & " . $this->lang->line('lastname'); ?></th>
                            <th>
                                <?php echo $this->lang->line('tel'); ?>
                            </th>
                            <th>
                                <?php echo $this->lang->line('email'); ?>
                            </th>
                            <th class="ac">
                                <?php echo $this->lang->line('categorie'); ?>
                            </th>
                            <th style="max-width: 200px;" class="ac">
                                <input onchange="autogen_select_or_unselect_all(this)" type="checkbox" />
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $n = 0;
                        if ($dataset) {
                            foreach ($dataset as $row) {
                                ?>
                                <tr>
                                    <td class="ac"><?php echo ++$n; ?></td>
                                    <td>
                                        <?php echo $row->nompren; ?>
                                    </td>
                                    <td>
                                        <?php echo $row->tel; ?>
                                    </td>
                                    <td>
                                        <?php echo $row->email; ?>
                                    </td>
                                    <td class="ac">
                                        <?php echo $row->categorie; ?>
                                    </td>
                                    <td class="ac">
                                        <input data-categorie="<?php echo $row->idCategorie; ?>" data-id="<?php echo $row->id; ?>" onchange="autogen_check_or_uncheck(this)" class="employe" type="checkbox" />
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
        <div class="panel-footer ar">
            <button onclick="ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_emploee_calcul');" type="button"  class="btn btn-sm btn-primary fl"> <i class="fa fa-arrow-left"></i> <?php echo $this->lang->line('precedent'); ?></button>
            <button onclick="conf_auto_gen()" type="button"  class="btn btn-sm btn-primary"> <i class="fa fa-magic"></i> <?php echo $this->lang->line('autogen'); ?></button>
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
        $(".datepicker").datepicker({
            language: '<?php echo $this->session->userdata('language'); ?>',
            format: 'dd/mm/yyyy',
            autoclose: true
        });

        var roleTable = $("#staff_rec_datatable").dataTable({
            "language": {"url": "<?php echo base_url(); ?>assets/plugins/dataTables/language.<?php echo $this->session->userdata('language'); ?>.js"},
            "iDisplayLength": 5,
            "aLengthMenu": [5, 10, 15, 20, 25, 50]
        });

    });
    
    
    
    function autogen_select_or_unselect_all(me) {
        if ($(me).is(':checked')) {
            $('#staff_rec_datatable .employe').prop('checked', true).addClass('selected-row');
        } else {
            $('#staff_rec_datatable .employe').prop('checked', false).removeClass('selected-row');
        }
    }
    
    function autogen_check_or_uncheck(me){
        if ($(me).is(':checked')) {
            $(me).addClass('selected-row');
        } else {
            $(me).removeClass('selected-row');
        }
    }
    
    function get_selected_employe_row() {
        var firstime = true, element = '[' , str ='';
        $("#staff_rec_datatable .selected-row").each(function () {
            if (!firstime) {
                str = ',';
            } else {
                firstime = false;
            }
            element += str + '{"employe":"' + $(this).attr("data-id") + '", "categorie":"'+ $(this).attr("data-categorie") +'"}'
        });
        element += ']';
        
        return element;
    }
    
    function conf_auto_gen(){
        if (!$("#form_employe_list").validationEngine("validate")) {
            return 0;
        }
        if (!$('#form_employe_list .selected-row').length) {
            notify("<?php echo $this->lang->line('noneselectedrow'); ?>", null, "error");
            return false;
        }
        confirmbox("auto_gen()");
    }
    
    function auto_gen(){
        try {
            wait('body',60);
            $.ajax({
                url: "<?php echo base_url(); ?>resourcehumaine/salaire_emploee_generate",
                type: "post",
                data: {
                    datedebut:$('#sal_periode_from').val(),
                    datefin: $('#sal_periode_to').val(),
                    remarque:$('#sal_remarque').val(),
                    employe: get_selected_employe_row()
                },
                success: function (data) {
                    unwait();
                    result = isjson(data);
                    if (result) {
                        if ($.trim(result.status) == "success") {
                            notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                            ajaxview('<?php echo base_url(); ?>resourcehumaine/salaire_emploee_calcul');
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
    
    
</script>




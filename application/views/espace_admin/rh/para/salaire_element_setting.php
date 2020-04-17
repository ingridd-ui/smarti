<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('elementsalaire'); ?></h3>
    </div>
</div>
<ul style="margin-bottom: 10px;" class="nav nav-tabs">
    <li id="li_payment_general_info" class="active"><a data-toggle="tab" href="#setting"><?php echo $this->lang->line('config'); ?></a></li>
</ul>
<div style="margin-bottom: 0px;" class="tab-content">

    <div id="fmr_element_sal_setting" class="tab-pane active">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <form  role="form" action="#" class="form-horizontal">
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line("basesalary"); ?></label>
                        <div class="col-sm-7 controls">
                            <select class="width-100" id="config_basesalary" placeholder="<?php echo $this->lang->line("basesalary"); ?>">
                                <option></option>
                                <?php $rsElement->getSelectOption("description",$config->confg_salairebase,'type'); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line("pret"); ?></label>
                        <div class="col-sm-7 controls">
                            <select class="width-100" id="config_pret" placeholder="<?php echo $this->lang->line("pret"); ?>">
                                <option></option>
                                <?php $rsElement->getSelectOption("description",$config->config_pret,'type'); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line("avancesalaire"); ?></label>
                        <div class="col-sm-7 controls">
                            <select class="width-100" id="config_avancesalaire" placeholder="<?php echo $this->lang->line("avancesalaire"); ?>">
                                <option></option>
                                <?php $rsElement->getSelectOption("description",$config->config_avancesalaire,'type'); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line("iuts"); ?></label>
                        <div class="col-sm-7 controls">
                            <select class="width-100" id="config_iuts" placeholder="<?php echo $this->lang->line("iuts"); ?>">
                                <option></option>
                                <?php $rsElement->getSelectOption("description",$config->config_iuts,'type'); ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-4 control-label"><?php echo $this->lang->line("cnss"); ?></label>
                        <div class="col-sm-7 controls">
                            <select class="width-100" id="config_cnss" placeholder="<?php echo $this->lang->line("cnss"); ?>">
                                <option></option>
                                <?php $rsElement->getSelectOption("description",$config->config_cnss,'type'); ?>
                            </select>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    jQuery(document).ready(function ($) {
        $("#fmr_element_sal_setting select").select2({allowClear: true});
        clear_select2error();
    });

    function conf_update_element_salaire_setting(me) {
        confirmbox('update_element_salaire_setting()');
    }

    function update_element_salaire_setting(me) {
        try {
            $("#" + me).button("loading");
            wait();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url() ?>resourcehumaine/update_element_salaire_setting",
                data: {
                    salairebase: $("#config_basesalary").val(),
                    cnss: $("#config_cnss").val(),
                    iuts: $("#config_iuts").val(),
                    pret: $("#config_pret").val(),
                    avancesalaire: $("#config_avancesalaire").val(),
                },
                success: function (data) {
                    result = isjson(data);
                    unwait();
                    if (result && $.trim(result.status) == "success") {
                        notify("<?php echo $this->lang->line('jssuccessend'); ?>", null, "success");
                        closepopupform();
                    } else {
                        notify("<?php echo $this->lang->line('jsserverencountererror'); ?>", null, "warning");
                    }
                }
            });
        } catch (err) {
            notify(err, null, "error");
        }
    }
</script>
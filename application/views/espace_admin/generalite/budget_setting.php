<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-gear"></i> 
            </span><?php echo $this->lang->line('budget'); ?></h3>
    </div>
</div>

<ul style="margin-bottom: 10px;" class="nav nav-tabs">
    <li id="li_payment_general_info" class="active"><a data-toggle="tab" href="#setting"><?php echo $this->lang->line('setting'); ?></a></li>

</ul>


<div style="margin-bottom: 0px;" class="tab-content">

    <div id="setting" class="tab-pane active">
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12">
                <form  role="form" action="#" class="form-horizontal">
                <div class="form-group">
                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("payrecuetud"); ?></label>
                    <div class="col-sm-7 controls">
                        <select class="width-100" id="payrecuetud" placeholder="<?php echo $this->lang->line("payrecuetud"); ?>">
                            <option></option>
                            <?php
                            if ($budgetList) {
                                foreach ($budgetList as $row) {
                                    if ($row->type > 0) {
                                        $sel = ($row->id == $currentYear->bEtudiant) ? 'selected="selected"':'';
                                        echo '<option '.$sel.' value="' . $row->id . '">' . $row->description . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("payeffectuersalaire"); ?></label>
                    <div class="col-sm-7 controls">
                        <select class="width-100" id="payeffectuersalaire" placeholder="<?php echo $this->lang->line("payeffectuersalaire"); ?>">
                            <option></option>
                            <?php
                            if ($budgetList) {
                                foreach ($budgetList as $row) {
                                    if ($row->type < 0) {
                                        $sel = ($row->id == $currentYear->bSalaire) ? 'selected="selected"':'';
                                        echo '<option '.$sel.' value="' . $row->id . '">' . $row->description . '</option>';
                                    }
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-sm-4 control-label"><?php echo $this->lang->line("payefectuervac"); ?></label>
                    <div class="col-sm-7 controls">
                        <select class="width-100" id="payefectuervac" placeholder="<?php echo $this->lang->line("payefectuervac"); ?>">
                            <option></option>
                            <?php
                            if ($budgetList) {
                                foreach ($budgetList as $row) {
                                    if ($row->type < 0) {
                                        $sel = ($row->id == $currentYear->bVacataire) ? 'selected="selected"':'';
                                        echo '<option '.$sel.' value="' . $row->id . '">' . $row->description . '</option>';
                                    }
                                }
                            }
                            ?>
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
        $("#payefectuervac, #payeffectuersalaire, #payrecuetud").select2({allowClear: true});
         clear_select2error();
    });
    
    function conf_update_budget_setting(me){
        confirmbox('update_budget_setting("'+ $(me).attr('id') +'")');
    }
    
    function update_budget_setting(me){
        try {
          $("#" + me).button("loading");
          wait();
          $.ajax({
              type: "POST",
              url: "<?php echo base_url() ?>generalite/update_budget_setting",
              data: {
                  year:"<?php echo $currentYear->id; ?>",
                  bEtudiant:$("#payrecuetud").val(),
                  bSalaire:$("#payeffectuersalaire").val(),
                  bVacataire:$("#payefectuervac").val()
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
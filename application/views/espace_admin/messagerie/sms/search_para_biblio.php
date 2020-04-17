<form id="frm_etudiant_search_para" class="form-horizontal">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line("dateretourprevu"); ?></label>
                <div class="col-md-8 controls">
                    <div class="input-group input-border"> 
                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                        <input value="" id="sms_dateretourprevu_startdate" name="sms_dateretourprevu_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                        <input value="" id="sms_dateretourprevu_enddate" name="sms_dateretourprevu_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-4 control-label"><?php echo $this->lang->line("dateemprunt"); ?></label>
                <div class="col-md-8 controls">
                    <div class="input-group input-border"> 
                        <span class="input-group-addon no-bd no-bg"><i class="fa fa-calendar"></i></span>
                        <input  id="sms_dateemprunt_startdate" name="sms_dateemprunt_startdate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("du"); ?> dd/mm/yyyy">
                        <input  id="sms_dateemprunt_enddate" name="sms_dateemprunt_enddate" class="datepicker no-bd" type="text" placeholder="<?php echo $this->lang->line("aux"); ?> dd/mm/yyyy">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
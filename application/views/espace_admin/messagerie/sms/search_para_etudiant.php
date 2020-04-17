<form id="frm_etudiant_search_para" class="form-horizontal">
    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label class="col-md-5 control-label"><?php echo $this->lang->line('anneescolaire'); ?></label>
                <div class="col-md-7 controls">
                    <select id="sms_annee" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                        <?php $rsAnnee->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-5 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                <div class="col-md-7 controls">
                    <select id="sms_filiere" class="width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select> 
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-5 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                <div class="col-md-7 controls">
                    <select id="sms_niveau" class="width-100">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-6">
        </div>
    </div>
</form>
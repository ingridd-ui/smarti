<form id="frm_etudiant_search_para" class="form-horizontal">
    <div class="row">
        <div class="col-md-8">
            <div class="form-group">
                <label class="col-md-6 control-label"><?php echo $this->lang->line('anneescolaire'); ?></label>
                <div class="col-md-6 controls">
                    <select id="sms_e_annee" placeholder="<?php echo $this->lang->line('anneescholaire'); ?>" class="width-100">
                        <?php $rsAnnee->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-6 control-label"><?php echo $this->lang->line('filiere'); ?></label>
                <div class="col-md-6 controls">
                    <select id="sms_e_filiere" class="width-100">
                        <option></option>
                        <?php $rsfiliere->getSelectOption("description"); ?>
                    </select> 
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-6 control-label"><?php echo $this->lang->line('niveau'); ?></label>
                <div class="col-md-6 controls">
                    <select id="sms_e_niveau" class="width-100">
                        <option></option>
                        <?php $rsniveau->getSelectOption("description"); ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-6 control-label"><?php echo $this->lang->line("soldesup"); ?></label>
                <div class="col-md-6 controls">
                    <input value="" class="width-100" type="text" id="sms_soldesup" name="soldesup" placeholder="0.00">
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-6 control-label"><?php echo $this->lang->line("soldeinf"); ?></label>
                <div class="col-md-6 controls">
                    <input value="" class="width-100" type="text" id="sms_soldeinf" name="soldeinf" placeholder="0.00">
                </div>
            </div>
        </div>
    </div>
</form>
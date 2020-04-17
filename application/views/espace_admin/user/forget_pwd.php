<div style="padding: 0; border: 0; box-shadow: none; margin: 0;" class="panel widget">
    <div style="margin-bottom: 20px;" class="panel-heading vd_bg-grey">
        <h3 class="panel-title"> <span class="menu-icon"> 
                <i class="fa fa-user"></i> 
            </span><?php echo $this->lang->line('title_fortpwd'); ?></h3>
    </div>

    <form id="frm_user_pwd" role="form" action="#" class="form-inline">
        <div class="form-group col-sm-10">
            <label class="col-sm-4 control-label"><?php echo $this->lang->line("email"); ?></label>
            <div class="col-sm-7 controls">
                <input class="validate[required, costum[email]]" type="text" id="user_email" name="user_email" placeholder="example@yahoo.fr">
            </div>
        </div>
        <div class="form-group col-sm-2">
            <button class="btn btn-primary"><?php echo $this->lang->line("send"); ?></button>
        </div>
    </form>
</div>

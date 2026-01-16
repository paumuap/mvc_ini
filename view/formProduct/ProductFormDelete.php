<div id="content">
    <form method="post" action="">
        <fieldset>
            <legend>Delete Product</legend>

            <label>Id *:</label>
            <input type="text" name="id" placeholder="Id" 
                   value="<?php if (isset($content)) echo $content->getId(); ?>" />

            <label>* Required fields</label>
            <input type="submit" name="action" value="delete" />
            <input type="submit" name="reset" value="reset" onClick="form_reset(this.form.id);" />
        </fieldset>
    </form>
</div>

<div id="content">
    <form method="post" action="">
        <fieldset>
            <legend>Modify Product</legend>

            <label>Id *:</label>
            <input type="text" name="id" placeholder="Id" 
                   value="<?php if (isset($content)) echo $content->getId(); ?>" />

            <label>Name *:</label>
            <input type="text" name="name" placeholder="Name" 
                   value="<?php if (isset($content)) echo $content->getName(); ?>" />

            <label>Price *:</label>
            <input type="text" name="price" placeholder="Price" 
                   value="<?php if (isset($content)) echo $content->getPrice(); ?>" />

            <label>Description:</label>
            <textarea name="description"><?php if (isset($content)) echo $content->getDescription(); ?></textarea>

            <label>Category:</label>
            <select name="category">
                <option value="">--Select--</option>
                <?php
                    $categories = CategoryFileDAO::getInstance()->listAll();
                    foreach ($categories as $cat) {
                        $selected = (isset($content) && $content->getCategory() && $content->getCategory()->getId() == $cat->getId()) ? "selected" : "";
                        echo "<option value='{$cat->getId()}' $selected>{$cat->getName()}</option>";
                    }
                ?>
            </select>

            <label>* Required fields</label>
            <input type="submit" name="action" value="modify" />
            <input type="submit" name="reset" value="reset" onClick="form_reset(this.form.id);" />
        </fieldset>
    </form>
</div>
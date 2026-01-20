<div id="content">
    <form method="post" action="">
        <fieldset>
            <legend>Add Product</legend>

            <label>Id *:</label>
            <input type="text" name="id" placeholder="Id"
                   value="<?php echo ($content instanceof Product)? htmlspecialchars($content->getId()) : ''; ?>" />

            <label>Name *:</label>
            <input type="text" name="name" placeholder="Name" value="<?php echo ($content instanceof Product) ? htmlspecialchars($content->getName()) : ''; ?>" />
 ? htmlspecialchars($content->getName()) : ''; ?>" />

            <label>Price *:</label>
            <input type="text" name="price" placeholder="Price" value="<?php echo ($content instanceof Product) ? htmlspecialchars($content->getPrice()) : ''; ?>" />

 ? htmlspecialchars($content->getPrice()) : ''; ?>" />

            <label>Description:</label>
            <textarea name="description" placeholder="Description"><?php
                echo ($content instanceof Product) ? htmlspecialchars($content->getDescription()) : '';
            ?></textarea>

            <label>Category *:</label>
            <select name="category">
                <option value="">-- Select category --</option>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat->getId(); ?>"
                            <?php
                            if (($content instanceof Product) && $content->getCategory() &&
                                $content->getCategory()->getId() == $cat->getId()) {
                                echo 'selected';
                            }
                            ?>>
                            <?php echo htmlspecialchars($cat->getName()); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <label>* Required fields</label>
            <input type="submit" name="action" value="add" />
            <input type="submit" name="reset" value="reset" onClick="form_reset('productForm');" />
        </fieldset>
    </form>
</div>

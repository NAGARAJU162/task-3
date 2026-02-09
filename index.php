<form method="GET">
    <input type="text" name="search" placeholder="Search posts..." 
           value="<?php echo isset($_GET['search']) ? $_GET['search'] : '' ?>">
    <button type="submit">Search</button>
</form>
<hr>

<form action="patterns.php" method="post">
  <label for="pattern_name">Pattern name:</label>
  <input type="text" id="pattern_name" name="pattern_name" value="<?php echo $pattern_name;?>">
  <br>
  <label for="num_questions">Number of questions:</label>
  <input type="number" id="num_questions" name="num_questions" value="<?php echo $num_questions;?>">
  <br><label for="labels">Labels:</label>
<input type="text" id="labels" name="labels[]" value="<?php echo implode(',', $labels);?>">
  <br>
  <input type="submit" value="Update question settings">
</form>
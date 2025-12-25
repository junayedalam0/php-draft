 <form method="POST" action="task.php" style="display:inline-block;">
                    <input type="hidden" name="action" value="deleteRequest">
                    <input type="hidden" name="taskid" value="<?php echo $singleMember['id']; ?>">
                    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure to delete?')">
                        Delete
                    </button>
                </form>
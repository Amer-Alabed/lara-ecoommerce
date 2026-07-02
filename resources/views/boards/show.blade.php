@extends('layouts.app')

@section('title', $board->title)

@section('header_actions')
    <form action="{{ route('boards.destroy', $board) }}" method="POST" onsubmit="return confirm('Delete this entire board? All columns and tasks will be deleted.')" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete Board</button>
    </form>
@endsection

@section('content')
<div class="board-wrapper">
    <!-- Action Bar -->
    <div class="board-action-bar glass">
        <div style="display:flex; flex-direction:column; gap:0.25rem;">
            <div style="display:flex; align-items:center; gap:0.5rem; color:var(--text-muted); font-size:0.85rem;">
                <a href="{{ route('boards.index') }}" style="color:inherit; text-decoration:none;">Dashboard</a>
                <span>&rsaquo;</span>
                <span style="color:var(--text-secondary);">{{ $board->title }}</span>
            </div>
            <h2 style="font-weight:700; font-size:1.5rem; margin-top:0.2rem;">{{ $board->title }}</h2>
        </div>
        <div>
            <button class="btn btn-primary" onclick="showAddColumnForm()">+ Add Column</button>
        </div>
    </div>

    <!-- Kanban Columns Grid -->
    <div class="columns-container">
        @foreach($board->columns as $column)
            <div class="column glass" data-id="{{ $column->id }}">
                <div class="column-header">
                    <span class="column-title">{{ $column->title }}</span>
                    <div class="column-actions">
                        <form action="{{ route('columns.destroy', $column) }}" method="POST" onsubmit="return confirm('Archive/Delete this column and its tasks?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="column-btn" title="Archive Column">&times;</button>
                        </form>
                    </div>
                </div>

                <!-- Cards List Drop Area -->
                <div class="cards-list">
                    @foreach($column->tasks as $task)
                        <div class="card" draggable="true" data-id="{{ $task->id }}" onclick="openTaskDetails({{ $task->id }})">
                            <span class="card-title">{{ $task->title }}</span>
                            <div class="card-tags">
                                <span class="badge badge-{{ $task->priority }}">{{ $task->priority }}</span>
                            </div>
                            <div class="card-footer">
                                <div class="card-meta-item">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    <span>{{ $task->comments->count() }}</span>
                                </div>
                                @if($task->due_date)
                                    <div class="card-meta-item">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <span>{{ $task->due_date->format('M d') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Add Task Interface -->
                <div style="padding:0 1rem 1rem 1rem;">
                    <button class="add-task-btn" onclick="showAddTaskInlineForm({{ $column->id }})">+ Add Task</button>
                    
                    <form action="{{ route('tasks.store', $column) }}" method="POST" class="inline-form" id="addTaskForm-{{ $column->id }}" style="display:none;">
                        @csrf
                        <input type="text" name="title" class="input-control" placeholder="Task name..." required>
                        <select name="priority" class="input-control">
                            <option value="low">Low Priority</option>
                            <option value="medium" selected>Medium Priority</option>
                            <option value="high">High Priority</option>
                        </select>
                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;" onclick="hideAddTaskInlineForm({{ $column->id }})">Cancel</button>
                            <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.8rem; font-size:0.8rem;">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Add Column Button Column -->
        <div class="column" style="background:none; border:none; width:300px; flex-shrink:0;">
            <button class="add-column-btn" id="addColumnBtn" onclick="showAddColumnInlineForm()">+ Add Column</button>
            <form action="{{ route('columns.store', $board) }}" method="POST" class="inline-form" id="addColumnForm" style="display:none;">
                @csrf
                <input type="text" name="title" class="input-control" placeholder="Column name..." required>
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;" onclick="hideAddColumnInlineForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.8rem; font-size:0.8rem;">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Task Details Modal -->
<div class="modal-overlay" id="taskDetailsModal">
    <div class="modal glass">
        <div class="modal-header">
            <h3 style="font-weight:600;" id="modalTaskTitleHeader">Task Details</h3>
            <button class="modal-close" onclick="closeTaskDetails()">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Edit Form -->
            <form id="editTaskForm" method="POST">
                @csrf
                @method('PUT')
                
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div style="display:flex; flex-direction:column; gap:0.4rem;">
                        <label style="font-size:0.85rem; color:var(--text-secondary);">Task Title</label>
                        <input type="text" name="title" id="modalTaskTitle" class="input-control" required>
                    </div>
                    
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div style="display:flex; flex-direction:column; gap:0.4rem;">
                            <label style="font-size:0.85rem; color:var(--text-secondary);">Priority</label>
                            <select name="priority" id="modalTaskPriority" class="input-control">
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div style="display:flex; flex-direction:column; gap:0.4rem;">
                            <label style="font-size:0.85rem; color:var(--text-secondary);">Due Date</label>
                            <input type="date" name="due_date" id="modalTaskDueDate" class="input-control">
                        </div>
                    </div>

                    <div style="display:flex; flex-direction:column; gap:0.4rem;">
                        <label style="font-size:0.85rem; color:var(--text-secondary);">Description</label>
                        <textarea name="description" id="modalTaskDescription" class="input-control" style="min-height:120px; resize:vertical;"></textarea>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:0.5rem;">
                        <button type="button" class="btn btn-danger" id="modalDeleteTaskBtn">Delete Task</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </div>
            </form>

            <!-- Comments Section -->
            <div class="comment-section">
                <h4 style="font-weight:600; margin-bottom:1rem; font-size:1.1rem;">Comments</h4>
                
                <form id="addCommentForm" method="POST" style="display:flex; gap:0.5rem;">
                    @csrf
                    <input type="text" name="content" id="commentContent" class="input-control" placeholder="Write a comment..." required>
                    <button type="submit" class="btn btn-primary" style="padding:0 1.2rem;">Post</button>
                </form>

                <div class="comments-list" id="modalCommentsList">
                    <!-- Loaded dynamically via JS -->
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Inline creation form handlers
    function showAddTaskInlineForm(columnId) {
        document.getElementById(`addTaskForm-${columnId}`).style.display = 'flex';
        event.currentTarget.style.display = 'none';
    }
    function hideAddTaskInlineForm(columnId) {
        document.getElementById(`addTaskForm-${columnId}`).style.display = 'none';
        const column = document.getElementById(`addTaskForm-${columnId}`).closest('.column');
        column.querySelector('.add-task-btn').style.display = 'flex';
    }
    function showAddColumnInlineForm() {
        document.getElementById('addColumnForm').style.display = 'flex';
        document.getElementById('addColumnBtn').style.display = 'none';
    }
    function hideAddColumnInlineForm() {
        document.getElementById('addColumnForm').style.display = 'none';
        document.getElementById('addColumnBtn').style.display = 'flex';
    }

    // Modal show/hide and AJAX details
    async function openTaskDetails(taskId) {
        try {
            const response = await fetch(`/tasks/${taskId}`, {
                headers: { 'Accept': 'application/json' }
            });
            const task = await response.json();

            // Populate inputs
            document.getElementById('modalTaskTitleHeader').textContent = task.title;
            document.getElementById('modalTaskTitle').value = task.title;
            document.getElementById('modalTaskPriority').value = task.priority;
            document.getElementById('modalTaskDescription').value = task.description || '';
            
            if (task.due_date) {
                const dateStr = new Date(task.due_date).toISOString().split('T')[0];
                document.getElementById('modalTaskDueDate').value = dateStr;
            } else {
                document.getElementById('modalTaskDueDate').value = '';
            }

            // Set action URLs
            document.getElementById('editTaskForm').action = `/tasks/${taskId}`;
            document.getElementById('addCommentForm').action = `/tasks/${taskId}/comments`;
            
            // Delete task action helper
            const deleteBtn = document.getElementById('modalDeleteTaskBtn');
            deleteBtn.onclick = async () => {
                if (confirm('Delete this task?')) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = `/tasks/${taskId}`;
                    
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = window.csrfToken;
                    
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    
                    form.appendChild(csrfInput);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            };

            // Render comments
            const commentsContainer = document.getElementById('modalCommentsList');
            commentsContainer.innerHTML = '';
            
            if (task.comments && task.comments.length > 0) {
                task.comments.forEach(comment => {
                    const dateStr = new Date(comment.created_at).toLocaleString();
                    const card = document.createElement('div');
                    card.className = 'comment-card';
                    card.innerHTML = `
                        <div class="comment-header">
                            <span>Posted on ${dateStr}</span>
                            <form action="/comments/${comment.id}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this comment?')">
                                <input type="hidden" name="_token" value="${window.csrfToken}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="column-btn" style="color:#ef4444; font-size:0.75rem;">Delete</button>
                            </form>
                        </div>
                        <div class="comment-content">${escapeHTML(comment.content)}</div>
                    `;
                    commentsContainer.appendChild(card);
                });
            } else {
                commentsContainer.innerHTML = '<p style="color:var(--text-muted); font-size:0.9rem; text-align:center; padding:1rem 0;">No comments yet.</p>';
            }

            document.getElementById('taskDetailsModal').classList.add('active');
        } catch (error) {
            console.error('Error fetching task details:', error);
            alert('Failed to load task details.');
        }
    }

    function closeTaskDetails() {
        document.getElementById('taskDetailsModal').classList.remove('active');
    }

    function escapeHTML(str) {
        return str.replace(/[&<>'"]/g, 
            tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
        );
    }

    // Tasks Drag and Drop JS setup
    let draggedTask = null;

    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('dragstart', (e) => {
            draggedTask = card;
            card.classList.add('dragging');
            e.dataTransfer.setData('text/plain', card.dataset.id);
        });
        card.addEventListener('dragend', () => {
            card.classList.remove('dragging');
            draggedTask = null;
        });
    });

    document.querySelectorAll('.cards-list').forEach(list => {
        list.addEventListener('dragover', (e) => {
            e.preventDefault();
            const afterElement = getDragAfterElement(list, e.clientY);
            if (afterElement == null) {
                list.appendChild(draggedTask);
            } else {
                list.insertBefore(draggedTask, afterElement);
            }
        });

        list.addEventListener('drop', async (e) => {
            e.preventDefault();
            if (!draggedTask) return;
            
            const columnId = list.closest('.column').dataset.id;
            const taskId = draggedTask.dataset.id;
            
            const taskIds = Array.from(list.querySelectorAll('.card')).map(card => card.dataset.id);
            
            try {
                const response = await fetch(`/tasks/${taskId}/move`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': window.csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        column_id: columnId,
                        task_ids: taskIds
                    })
                });
                const data = await response.json();
                console.log('Task order updated:', data);
            } catch (error) {
                console.error('Error reordering task:', error);
            }
        });
    });

    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.card:not(.dragging)')];
        
        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;
            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }
</script>
@endsection

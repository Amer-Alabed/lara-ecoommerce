@extends('layouts.app')

@font-family('Outfit')
@title('Dashboard')

@section('header_actions')
    <button class="btn btn-primary" onclick="showNewBoardForm()">+ Create Board</button>
@endsection

@section('content')
<div class="container">
    <div class="page-header">
        <div class="page-title">
            <h1>Workspace Boards</h1>
            <p>Select a board to view, drag, drop and manage tasks.</p>
        </div>
    </div>

    @if($boards->isEmpty())
        <div class="empty-state glass">
            <h3>No Boards Found</h3>
            <p>Get started by creating your first Kanban task board.</p>
            <button class="btn btn-primary" onclick="showNewBoardForm()">+ Create First Board</button>
        </div>
    @else
        <div class="boards-grid">
            @foreach($boards as $board)
                <a href="{{ route('boards.show', $board) }}" class="board-card glass">
                    <div class="board-info">
                        <h3>{{ $board->title }}</h3>
                        <p>{{ $board->description ?? 'No description provided.' }}</p>
                    </div>
                    <div class="board-footer">
                        <span>{{ $board->columns->count() }} columns</span>
                        <form action="{{ route('boards.destroy', $board) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this board?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="column-btn" style="color: #ef4444;" onclick="event.stopPropagation();">
                                Delete
                            </button>
                        </form>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

<!-- New Board Modal -->
<div class="modal-overlay" id="newBoardModal">
    <div class="modal glass">
        <div class="modal-header">
            <h3 style="font-weight:600;">Create New Board</h3>
            <button class="modal-close" onclick="closeNewBoardForm()">&times;</button>
        </div>
        <form action="{{ route('boards.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div style="display:flex; flex-direction:column; gap:0.5rem;">
                    <label style="font-size:0.9rem; color:var(--text-secondary);">Board Title</label>
                    <input type="text" name="title" class="input-control" required placeholder="e.g., Sprint Planning, Product Launch">
                </div>
                <div style="display:flex; flex-direction:column; gap:0.5rem;">
                    <label style="font-size:0.9rem; color:var(--text-secondary);">Description</label>
                    <textarea name="description" class="input-control" style="min-height:100px; resize:vertical;" placeholder="Brief description of this board's goals..."></textarea>
                </div>
                <div class="form-actions" style="margin-top:1rem;">
                    <button type="button" class="btn btn-secondary" onclick="closeNewBoardForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Board</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showNewBoardForm() {
        document.getElementById('newBoardModal').classList.add('active');
    }
    function closeNewBoardForm() {
        document.getElementById('newBoardModal').classList.remove('active');
    }
</script>
@endsection

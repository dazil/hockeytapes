<?php $__env->startSection('title', 'NHL Games - HockeyTapes'); ?>

<?php $__env->startSection('content'); ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1><i class="bi bi-calendar-event"></i> NHL Games</h1>
                <p class="text-muted mb-0">Browse and search through <?php echo e(number_format($games->total())); ?> NHL games</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <!-- View Toggle -->
                <div class="btn-group" role="group" aria-label="View toggle">
                    <input type="radio" class="btn-check" name="view" id="view-card" value="card" autocomplete="off" <?php echo e(request('view', 'card') == 'card' ? 'checked' : ''); ?>>
                    <label class="btn btn-outline-primary" for="view-card" title="Card View">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </label>
                    <input type="radio" class="btn-check" name="view" id="view-list" value="list" autocomplete="off" <?php echo e(request('view') == 'list' ? 'checked' : ''); ?>>
                    <label class="btn btn-outline-primary" for="view-list" title="List View">
                        <i class="bi bi-list-ul"></i>
                    </label>
                </div>
                <!-- Sorting Controls -->
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="sort-by" style="width: auto;">
                        <option value="date" <?php echo e(request('sort_by', 'date') == 'date' ? 'selected' : ''); ?>>Date</option>
                        <option value="away_team" <?php echo e(request('sort_by') == 'away_team' ? 'selected' : ''); ?>>Away Team</option>
                        <option value="home_team" <?php echo e(request('sort_by') == 'home_team' ? 'selected' : ''); ?>>Home Team</option>
                        <option value="away_goals" <?php echo e(request('sort_by') == 'away_goals' ? 'selected' : ''); ?>>Away Goals</option>
                        <option value="home_goals" <?php echo e(request('sort_by') == 'home_goals' ? 'selected' : ''); ?>>Home Goals</option>
                        <option value="season" <?php echo e(request('sort_by') == 'season' ? 'selected' : ''); ?>>Season</option>
                        <option value="type" <?php echo e(request('sort_by') == 'type' ? 'selected' : ''); ?>>Type</option>
                        <option value="attendance" <?php echo e(request('sort_by') == 'attendance' ? 'selected' : ''); ?>>Attendance</option>
                    </select>
                    <select class="form-select form-select-sm" id="sort-order" style="width: auto;">
                        <option value="desc" <?php echo e(request('sort_order', 'desc') == 'desc' ? 'selected' : ''); ?>>Desc</option>
                        <option value="asc" <?php echo e(request('sort_order') == 'asc' ? 'selected' : ''); ?>>Asc</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel"></i> Filters</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('games.index')); ?>" id="filter-form">
                    <!-- Preserve view and sorting parameters -->
                    <input type="hidden" name="view" id="filter-view" value="<?php echo e(request('view', 'card')); ?>">
                    <input type="hidden" name="sort_by" id="filter-sort-by" value="<?php echo e(request('sort_by', 'date')); ?>">
                    <input type="hidden" name="sort_order" id="filter-sort-order" value="<?php echo e(request('sort_order', 'desc')); ?>">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Teams <small class="text-muted">(Select up to 2)</small></label>
                            <?php
                                // Handle both 'teams' array and legacy 'team' parameter
                                $selectedTeams = [];
                                if (request()->has('teams')) {
                                    $selectedTeams = request('teams', []);
                                    $selectedTeams = is_array($selectedTeams) ? $selectedTeams : ($selectedTeams ? [$selectedTeams] : []);
                                } elseif (request()->has('team')) {
                                    // Backward compatibility
                                    $selectedTeams = [request('team')];
                                }
                            ?>
                            <!-- Team Search Input -->
                            <div class="position-relative">
                                <input type="text" class="form-control" id="team-search" placeholder="Search for a team..." autocomplete="off">
                                <!-- Hidden inputs for selected teams -->
                                <div id="team-inputs-container">
                                    <?php $__currentLoopData = $selectedTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <input type="hidden" name="teams[]" value="<?php echo e($team); ?>">
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <!-- Dropdown Results -->
                                <div id="team-dropdown" class="position-absolute w-100 border rounded shadow-sm mt-1" style="display: none; max-height: 300px; overflow-y: auto; z-index: 1000;">
                                    <!-- Results will be populated by JavaScript -->
                                </div>
                            </div>
                            <!-- Selected Teams Tags -->
                            <div id="selected-teams-tags" class="mt-2" style="min-height: 28px;">
                                <?php $__currentLoopData = $selectedTeams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="badge bg-primary me-1 mb-1 team-tag" data-team="<?php echo e($team); ?>">
                                        <?php echo e($team); ?>

                                        <button type="button" class="btn-close btn-close-white ms-1" aria-label="Remove" style="font-size: 0.7em;"></button>
                                    </span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <small class="text-muted" id="team-count"><?php echo e(count($selectedTeams)); ?> of 2 teams selected</small>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Season</label>
                            <select class="form-select" name="season">
                                <option value="">All Seasons</option>
                                <?php $__currentLoopData = $seasons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $season): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($season); ?>" <?php echo e(request('season') == $season ? 'selected' : ''); ?>><?php echo e($season); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type">
                                <option value="">All Types</option>
                                <option value="Regular Season" <?php echo e(request('type') == 'Regular Season' ? 'selected' : ''); ?>>Regular Season</option>
                                <option value="Playoff" <?php echo e(request('type') == 'Playoff' ? 'selected' : ''); ?>>Playoff</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Date From</label>
                            <input type="date" class="form-control" name="date_from" value="<?php echo e(request('date_from')); ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Date To</label>
                            <input type="date" class="form-control" name="date_to" value="<?php echo e(request('date_to')); ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Apply Filters</button>
                            <a href="<?php echo e(route('games.index')); ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Clear</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Card View -->
<div class="row" id="card-view" style="display: <?php echo e(request('view', 'card') == 'card' ? 'flex' : 'none'); ?>;">
    <?php $__empty_1 = true; $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card game-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-<?php echo e($game->type == 'Playoff' ? 'danger' : 'primary'); ?> team-badge">
                            <?php echo e($game->type); ?>

                        </span>
                        <small class="text-muted"><?php echo e($game->date->format('M d, Y')); ?></small>
                    </div>
                    <h6 class="card-title mb-3">
                        <span class="badge bg-secondary"><?php echo e($game->away_team); ?></span>
                        <i class="bi bi-arrow-right mx-2"></i>
                        <span class="badge bg-secondary"><?php echo e($game->home_team); ?></span>
                    </h6>
                    <div class="mb-2">
                        <strong><?php echo e($game->away_goals); ?></strong> - <strong><?php echo e($game->home_goals); ?></strong>
                        <?php if($game->result != 'Full Time'): ?>
                            <span class="badge bg-warning text-dark ms-2"><?php echo e($game->result); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="text-muted small mb-2">
                        Season: <?php echo e($game->season); ?>

                        <?php if($game->attendance): ?>
                            | Attendance: <?php echo e(number_format($game->attendance)); ?>

                        <?php endif; ?>
                    </div>
                    <a href="<?php echo e(route('games.show', $game->id)); ?>" class="btn btn-sm btn-outline-primary">
                        View Details <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No games found matching your criteria.
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- List View -->
<div class="row" id="list-view" style="display: <?php echo e(request('view') == 'list' ? 'block' : 'none'); ?>;">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Away Team</th>
                                <th>Score</th>
                                <th>Home Team</th>
                                <th>Season</th>
                                <th>Attendance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td>
                                        <small class="text-muted"><?php echo e($game->date->format('M d, Y')); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($game->type == 'Playoff' ? 'danger' : 'primary'); ?>">
                                            <?php echo e($game->type); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e($game->away_team); ?></span>
                                    </td>
                                    <td>
                                        <strong><?php echo e($game->away_goals); ?></strong> - <strong><?php echo e($game->home_goals); ?></strong>
                                        <?php if($game->result != 'Full Time'): ?>
                                            <span class="badge bg-warning text-dark ms-2"><?php echo e($game->result); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e($game->home_team); ?></span>
                                    </td>
                                    <td><?php echo e($game->season); ?></td>
                                    <td>
                                        <?php if($game->attendance): ?>
                                            <?php echo e(number_format($game->attendance)); ?>

                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('games.show', $game->id)); ?>" class="btn btn-sm btn-outline-primary">
                                            View <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="alert alert-info mb-0">
                                            <i class="bi bi-info-circle"></i> No games found matching your criteria.
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <?php echo e($games->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
(function() {
    // Get current URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    
    // Initialize view from URL or localStorage
    let currentView = urlParams.get('view') || localStorage.getItem('games-view') || 'card';
    
    // Initialize sorting from URL
    let sortBy = urlParams.get('sort_by') || 'date';
    let sortOrder = urlParams.get('sort_order') || 'desc';
    
    // Set initial view
    document.getElementById('view-card').checked = currentView === 'card';
    document.getElementById('view-list').checked = currentView === 'list';
    document.getElementById('card-view').style.display = currentView === 'card' ? 'flex' : 'none';
    document.getElementById('list-view').style.display = currentView === 'list' ? 'block' : 'none';
    
    // Set initial sorting
    document.getElementById('sort-by').value = sortBy;
    document.getElementById('sort-order').value = sortOrder;
    
    // Function to update URL and reload
    function updateUrlAndReload(params) {
        const newParams = new URLSearchParams(window.location.search);
        Object.keys(params).forEach(key => {
            if (params[key]) {
                newParams.set(key, params[key]);
            } else {
                newParams.delete(key);
            }
        });
        window.location.search = newParams.toString();
    }
    
    // View toggle handlers
    document.getElementById('view-card').addEventListener('change', function() {
        if (this.checked) {
            localStorage.setItem('games-view', 'card');
            updateUrlAndReload({ view: 'card' });
        }
    });
    
    document.getElementById('view-list').addEventListener('change', function() {
        if (this.checked) {
            localStorage.setItem('games-view', 'list');
            updateUrlAndReload({ view: 'list' });
        }
    });
    
    // Sorting handlers
    document.getElementById('sort-by').addEventListener('change', function() {
        updateUrlAndReload({
            sort_by: this.value,
            sort_order: document.getElementById('sort-order').value
        });
    });
    
    document.getElementById('sort-order').addEventListener('change', function() {
        updateUrlAndReload({
            sort_by: document.getElementById('sort-by').value,
            sort_order: this.value
        });
    });
    
    // Update filter form when submitting filters
    document.getElementById('filter-form').addEventListener('submit', function() {
        const viewInput = document.querySelector('input[name="view"]:checked');
        if (viewInput) {
            document.getElementById('filter-view').value = viewInput.value;
        }
        document.getElementById('filter-sort-by').value = document.getElementById('sort-by').value;
        document.getElementById('filter-sort-order').value = document.getElementById('sort-order').value;
    });
    
    // Team search and tag management
    const allTeams = <?php echo json_encode($teams, 15, 512) ?>;
    const selectedTeams = new Set(<?php echo json_encode($selectedTeams, 15, 512) ?>);
    const teamSearchInput = document.getElementById('team-search');
    const teamDropdown = document.getElementById('team-dropdown');
    const selectedTeamsTags = document.getElementById('selected-teams-tags');
    const teamInputsContainer = document.getElementById('team-inputs-container');
    
    function updateTeamInputs() {
        // Clear existing hidden inputs
        teamInputsContainer.innerHTML = '';
        
        // Create new hidden inputs for selected teams
        selectedTeams.forEach(team => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'teams[]';
            input.value = team;
            teamInputsContainer.appendChild(input);
        });
    }
    
    function updateTeamCount() {
        const count = selectedTeams.size;
        const teamCountElement = document.getElementById('team-count');
        
        if (count === 0) {
            teamCountElement.textContent = '0 of 2 teams selected';
            teamCountElement.className = 'text-muted';
        } else if (count === 1) {
            teamCountElement.textContent = '1 of 2 teams selected';
            teamCountElement.className = 'text-muted';
        } else {
            teamCountElement.textContent = '2 of 2 teams selected - Showing games between these teams';
            teamCountElement.className = 'text-success';
        }
    }
    
    function renderSelectedTeams() {
        selectedTeamsTags.innerHTML = '';
        selectedTeams.forEach(team => {
            const tag = document.createElement('span');
            tag.className = 'badge bg-primary me-1 mb-1 team-tag';
            tag.setAttribute('data-team', team);
            tag.innerHTML = `${team} <button type="button" class="btn-close btn-close-white ms-1" aria-label="Remove" style="font-size: 0.7em;"></button>`;
            
            // Remove team when close button is clicked
            tag.querySelector('.btn-close').addEventListener('click', function(e) {
                e.stopPropagation();
                removeTeam(team);
            });
            
            selectedTeamsTags.appendChild(tag);
        });
        updateTeamInputs();
        updateTeamCount();
    }
    
    function addTeam(team) {
        if (selectedTeams.size >= 2) {
            alert('You can only select up to 2 teams. Please remove one team first.');
            return false;
        }
        
        if (!selectedTeams.has(team)) {
            selectedTeams.add(team);
            renderSelectedTeams();
            teamSearchInput.value = '';
            teamDropdown.style.display = 'none';
            return true;
        }
        return false;
    }
    
    function removeTeam(team) {
        selectedTeams.delete(team);
        renderSelectedTeams();
    }
    
    function filterTeams(searchTerm) {
        const term = searchTerm.toLowerCase().trim();
        if (!term) {
            return [];
        }
        
        return allTeams.filter(team => {
            const teamLower = team.toLowerCase();
            return teamLower.includes(term) && !selectedTeams.has(team);
        });
    }
    
    function updateDropdownTheme() {
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        if (currentTheme === 'dark') {
            teamDropdown.className = 'position-absolute w-100 border rounded shadow-sm mt-1';
            teamDropdown.style.backgroundColor = 'var(--bs-dark)';
            teamDropdown.style.borderColor = 'rgba(255, 255, 255, 0.125)';
        } else {
            teamDropdown.className = 'position-absolute w-100 bg-white border rounded shadow-sm mt-1';
            teamDropdown.style.backgroundColor = '';
            teamDropdown.style.borderColor = '';
        }
    }
    
    function renderDropdown(results) {
        teamDropdown.innerHTML = '';
        updateDropdownTheme();
        
        const currentTheme = document.documentElement.getAttribute('data-bs-theme');
        const hoverColor = currentTheme === 'dark' ? 'rgba(255, 255, 255, 0.1)' : '#f8f9fa';
        
        if (results.length === 0) {
            const noResults = document.createElement('div');
            noResults.className = 'p-2 text-muted';
            noResults.textContent = 'No teams found';
            teamDropdown.appendChild(noResults);
        } else {
            results.forEach(team => {
                const item = document.createElement('div');
                item.className = 'p-2 cursor-pointer team-dropdown-item';
                item.style.cursor = 'pointer';
                item.textContent = team;
                
                item.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = hoverColor;
                });
                item.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
                
                item.addEventListener('click', function() {
                    addTeam(team);
                });
                
                teamDropdown.appendChild(item);
            });
        }
    }
    
    // Watch for theme changes and update dropdown
    const themeObserver = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'data-bs-theme') {
                updateDropdownTheme();
            }
        });
    });
    
    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-bs-theme']
    });
    
    // Search input handler
    teamSearchInput.addEventListener('input', function() {
        const searchTerm = this.value;
        if (searchTerm.length > 0) {
            const results = filterTeams(searchTerm);
            renderDropdown(results);
            teamDropdown.style.display = 'block';
        } else {
            teamDropdown.style.display = 'none';
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!teamSearchInput.contains(e.target) && !teamDropdown.contains(e.target)) {
            teamDropdown.style.display = 'none';
        }
    });
    
    // Initialize
    renderSelectedTeams();
    updateTeamCount();
})();
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/games/index.blade.php ENDPATH**/ ?>
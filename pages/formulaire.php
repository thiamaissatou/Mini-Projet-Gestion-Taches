<div id="layoutSidenav_content">
    <div class="container-fluid px-4">
        <h1 class="mt-4 text-center">Gestion des Taches</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="gestion/actions.php" method="post" class="needs-validation" id="formulaire">
                    <input type="hidden" name="action"
                        value="<?= $tache_a_modifier ? "modifier" : "ajouter" ?>">
                    <?php if ($tache_a_modifier): ?>
                        <input type="hidden" name="id"
                            value="<?= (int)$tache_a_modifier['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Titre
                        </label>
                        <input type="text"
                            name="titre"
                            id="titre"
                            class="form-control"
                            required
                            maxlength="120"
                            value="<?= htmlspecialchars($tache_a_modifier['titre'] ?? '') ?>">
                        <span class="error" id="titreError"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Description
                        </label>
                        <textarea name="description"
                            id="description"
                            class="form-control"
                            rows="4"
                            required
                            maxlength="600"><?= htmlspecialchars($tache_a_modifier['description'] ?? '') ?></textarea>
                        <span class="error" id="descriptionError"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Priorité
                        </label>
                        <select name="priorite" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <option value="basse"
                                <?= ($tache_a_modifier['priorite'] ?? '') == "basse" ? "selected" : "" ?>>
                                Basse
                            </option>
                            <option value="moyenne"
                                <?= ($tache_a_modifier['priorite'] ?? '') == "moyenne" ? "selected" : "" ?>>
                                Moyenne
                            </option>
                            <option value="haute"
                                <?= ($tache_a_modifier['priorite'] ?? '') == "haute" ? "selected" : "" ?>>
                                Haute
                            </option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Date limite
                        </label>
                        <input type="date"
                            name="date_limite"
                            class="form-control"
                            required
                            value="<?= htmlspecialchars($tache_a_modifier['date_limite'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Responsable
                        </label>
                        <input type="text"
                            name="responsable"
                            id="responsable"
                            class="form-control"
                            placeholder="Nom et Prénom"
                            required
                            maxlength="120"
                            value="<?= htmlspecialchars($tache_a_modifier['responsable'] ?? '') ?>">
                        <span class="error" id="responsableError"></span>
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit"
                            class="btn btn-secondary btn-lg">
                            <i class="fas fa-save me-2"></i>
                            <?= $tache_a_modifier
                                ? "Enregistrer Modifications"
                                : "Ajouter la tâche" ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- RECHERCHE ET FILTRE -->

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <!-- RECHERCHE -->
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-search me-1"></i>
                            Recherche
                        </label>
                        <input type="text"
                            id="recherche"
                            class="form-control"
                            placeholder="Rechercher par titre ou description">
                    </div>
                    <!-- FILTRE STATUT -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Statut
                        </label>
                        <select id="filtre_statut" class="form-select">
                            <option value="">Tous les statuts</option>
                            <option value="a faire">A faire</option>
                            <option value="en cours">En cours</option>
                            <option value="termine">Terminé</option>
                        </select>
                    </div>
                    <!-- FILTRE PRIORITE -->
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Priorité
                        </label>
                        <select id="filtre_priorite" class="form-select">
                            <option value="">Toutes les priorités</option>
                            <option value="basse">Basse</option>
                            <option value="moyenne">Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>

                    </div>
                    <!-- REINITIAlISATION -->
                    <div class="col-md-1 d-grid">
                        <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="resetFiltres()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <!-- LISTE TACHES -->

        <div class="card shadow mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Liste des Taches
            </div>
            <div class="card-body">
                <div class="row">
                    <?php foreach ($taches as $t): ?>
                        <div class="col-md-4 task-card mb-4">
                            <div class="card shadow-sm h-100 <?= ($t['statut'] !== 'termine' && $t['date_limite'] < date('Y-m-d')) ? 'border border-danger border-2' : '' ?>">
                                <div class="card-body d-flex flex-column">
                                    <!-- TITRE -->
                                    <h5 class="fw-bold text-uppercase mb-2 titre text-center">
                                        <?= htmlspecialchars($t['titre']) ?>
                                    </h5>
                                    <!-- DESCRIPTION -->
                                    <p class="text-muted small mb-3 description">
                                        <?= nl2br(htmlspecialchars($t['description'])) ?>
                                    </p>
                                    <!-- BADGES -->
                                    <div class="mb-2 d-flex gap-2 flex-wrap">
                                        <span class="badge bg-dark text-uppercase">
                                            Priorité : <?= htmlspecialchars($t['priorite']) ?>
                                        </span>
                                        <span class="badge text-uppercase <?= $t['statut'] == 'a faire' ? 'bg-secondary' : ($t['statut'] == 'en cours' ? 'bg-warning text-dark' : 'bg-success') ?>">
                                            <?= htmlspecialchars($t['statut']) ?>
                                        </span>
                                    </div>
                                    <!-- DATE -->
                                    <p class="small mb-3">
                                        <i class="fas fa-calendar-alt me-1"></i>
                                        <?= htmlspecialchars($t['date_limite']) ?>
                                    </p>
                                    <!-- FORM STATUT -->
                                    <form action="gestion/actions.php" method="post" class="mb-3">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <label class="form-label fw-semibold small">
                                            Changer le statut
                                        </label>
                                        <select name="statut"
                                            class="form-select form-select-sm"
                                            onchange="this.form.submit()">
                                            <option value="a faire" <?= $t['statut'] == 'a faire' ? 'selected' : '' ?>>A faire</option>
                                            <option value="en cours" <?= $t['statut'] == 'en cours' ? 'selected' : '' ?>>En cours</option>
                                            <option value="termine" <?= $t['statut'] == 'termine' ? 'selected' : '' ?>>Terminé</option>
                                        </select>
                                    </form>
                                    <!-- ACTIONS -->
                                    <div class="d-flex gap-2 mt-auto">
                                        <a href="index.php?modifier=<?= $t['id'] ?>"
                                            class="btn btn-sm btn-outline-primary w-100">
                                            <i class="fas fa-edit me-1"></i>
                                            Modifier
                                        </a>
                                        <a href="gestion/actions.php?supprimer=<?= $t['id'] ?>"
                                            class="btn btn-sm btn-outline-danger w-100"
                                            onclick="return confirm('Supprimer cette tâche ?');">
                                            <i class="fas fa-trash me-1"></i>
                                            Supprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
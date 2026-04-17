<section class="space-y-6">
    <div class="rounded-3xl bg-white p-8 shadow-lg ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                    Fiche chantier
                </p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">
                    <?php echo $project['title']; ?>
                </h1>
                <p class="mt-4 max-w-3xl text-slate-600 leading-8">
                    <?php echo $project['description']; ?>
                </p>
            </div>

            <span class="inline-flex w-fit rounded-full bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700">
                <?php echo $project['status']; ?>
            </span>
        </div>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Progression</h2>

            <div class="mt-5 h-4 w-full rounded-full bg-slate-200">
                <div
                    class="h-4 rounded-full bg-blue-600"
                    style="width: <?php echo $project['progress']; ?>%;"
                ></div>
            </div>

            <p class="mt-3 text-sm text-slate-600">
                Avancement global : <strong><?php echo $project['progress']; ?>%</strong>
            </p>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Informations</h2>

            <ul class="mt-4 space-y-3 text-slate-600">
                <li><strong>ID :</strong> <?php echo $project['id']; ?></li>
                <li><strong>Statut :</strong> <?php echo $project['status']; ?></li>
                <li><strong>Titre :</strong> <?php echo $project['title']; ?></li>
            </ul>
        </div>
    </div>

    <section class="grid gap-6 md:grid-cols-2">
        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Equipe du chantier</h2>
            <p class="mt-2 text-sm text-slate-600">
                Le createur du chantier peut ajouter des personnes et leur attribuer un role projet.
            </p>

            <div class="mt-4 space-y-3 text-sm">
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="font-semibold text-slate-800">Createur du chantier</p>
                    <?php if (!empty($ownerUser)): ?>
                        <p class="text-slate-600">
                            <?php echo htmlspecialchars($ownerUser['name']); ?> (<?php echo htmlspecialchars($ownerUser['email']); ?>)
                            - role projet: owner
                        </p>
                    <?php else: ?>
                        <p class="text-slate-600">Utilisateur #<?php echo (int) $project['user_id']; ?> - role projet: owner</p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($members)): ?>
                    <?php foreach ($members as $member): ?>
                        <div class="rounded-xl border border-slate-200 px-4 py-3">
                            <p class="font-semibold text-slate-800">
                                <?php echo htmlspecialchars($member['name']); ?> (<?php echo htmlspecialchars($member['email']); ?>)
                            </p>
                            <p class="text-slate-600">
                                Role projet: <?php echo htmlspecialchars($member['member_role']); ?>
                            </p>

                            <?php if (!empty($isOwner)): ?>
                                <form action="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/members/<?php echo (int) $member['user_id']; ?>/delete"
                                      method="POST"
                                      class="mt-2"
                                      onsubmit="return confirm('Retirer ce membre du chantier ?');">
                                    <button type="submit"
                                            class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                        Retirer du chantier
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-slate-600">Aucun membre additionnel pour le moment.</p>
                <?php endif; ?>
            </div>

            <?php if (!empty($isOwner)): ?>
                <form action="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/members/store"
                      method="POST"
                      class="mt-6 space-y-3 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <h3 class="font-semibold text-slate-800">Ajouter ou mettre a jour un membre</h3>
                    <input type="email"
                           name="email"
                           placeholder="email@exemple.com"
                           class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
                    <select name="member_role"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm">
                        <option value="member">member</option>
                        <option value="validator">validator</option>
                        <option value="manager">manager</option>
                    </select>
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                        Ajouter / Mettre a jour
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-lg ring-1 ring-slate-200">
            <h2 class="text-xl font-bold text-slate-900">Activite recente de l equipe</h2>
            <p class="mt-2 text-sm text-slate-600">
                Le createur suit ici les actions effectuees sur les decisions du chantier.
            </p>

            <?php if (empty($recentActions)): ?>
                <p class="mt-4 text-slate-600">Aucune action enregistree pour le moment.</p>
            <?php else: ?>
                <div class="mt-4 space-y-3">
                    <?php foreach ($recentActions as $action): ?>
                        <article class="rounded-xl border border-slate-200 px-4 py-3">
                            <p class="font-semibold text-slate-800">
                                <?php echo htmlspecialchars($action['user_name']); ?>:
                                <?php echo htmlspecialchars($action['from_status']); ?> -> <?php echo htmlspecialchars($action['to_status']); ?>
                            </p>
                            <p class="text-sm text-slate-600">
                                Decision: <?php echo htmlspecialchars($action['decision_title']); ?>
                            </p>
                            <p class="text-sm text-slate-500"><?php echo htmlspecialchars($action['message']); ?></p>
                            <p class="mt-1 text-xs text-slate-500"><?php echo htmlspecialchars($action['created_at']); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-bold text-slate-900">Photos</h2>

        <?php if (empty($photos)): ?>
            <p class="mt-4 text-slate-600">Aucune photo.</p>
        <?php else: ?>
            <div class="mt-6 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($photos as $photo): ?>
                    <article class="rounded-2xl bg-white p-4 shadow ring-1 ring-slate-200">
                        <img
                            src="<?php echo BASE_URL; ?>/../storage/uploads/<?php echo htmlspecialchars($photo['stored_name']); ?>"
                            alt="<?php echo htmlspecialchars($photo['original_name']); ?>"
                            class="h-56 w-full rounded-xl object-cover"
                        >

                        <div class="mt-4 flex items-center justify-between gap-3">
                            <p class="truncate text-sm text-slate-600">
                                <?php echo htmlspecialchars($photo['original_name']); ?>
                            </p>

                            <form action="/media/<?php echo (int) $photo['id']; ?>/delete" method="POST">
                                <button type="submit"
                                        class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="mt-10">
        <h2 class="text-2xl font-bold text-slate-900">Documents</h2>

        <?php if (empty($documents)): ?>
            <p class="mt-4 text-slate-600">Aucun document.</p>
        <?php else: ?>
            <div class="mt-6 space-y-4">
                <?php foreach ($documents as $document): ?>
                    <article class="rounded-2xl bg-white p-4 shadow ring-1 ring-slate-200">
                        <div class="flex items-center justify-between gap-4">
                            <a href="/uploads/<?php echo htmlspecialchars($document['stored_name']); ?>"
                            target="_blank"
                            class="font-medium text-blue-600 hover:underline">
                                <?php echo htmlspecialchars($document['original_name']); ?>
                            </a>

                            <form action="/media/<?php echo (int) $document['id']; ?>/delete" method="POST">
                                <button type="submit"
                                        class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <form action="<?php echo BASE_URL; ?>/media/store" method="POST" enctype="multipart/form-data" class="space-y-4">
        <input type="hidden" name="entity_type" value="project">
        <input type="hidden" name="entity_id" value="<?php echo (int) $project['id']; ?>">
        <input type="hidden" name="category" value="photo">

        <input type="file" name="file" class="block w-full rounded-xl border border-slate-300 px-4 py-3">
        
        <button type="submit"
                class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700">
            Ajouter une photo
        </button>
    </form>

    <div class="flex flex-wrap gap-4">
        <a href="<?php echo BASE_URL; ?>/projects"
        class="inline-flex rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
            Retour à la liste
        </a>

        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/updates"
       class="inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
            Voir les updates
        </a>

        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/decisions"
       class="inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
            Voir les decisions
        </a>

        <a href="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/edit"
        class="inline-flex rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-amber-600">
            Modifier le projet
        </a>

        <form action="<?php echo BASE_URL; ?>/projects/<?php echo (int) $project['id']; ?>/delete"
          method="POST"
          onsubmit="return confirm('Voulez-vous vraiment supprimer ce projet ?');">
            <button
                type="submit"
                class="inline-flex rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-700">
                Supprimer le projet
            </button>
        </form>
    </div>
</section>
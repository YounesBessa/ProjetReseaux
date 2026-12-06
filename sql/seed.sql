-- Demo data for OnRunTime. Loaded after schema.sql (by Docker on first start, or by bin/reset-demo.php).
-- Demo account: demo@example.com (or pseudo "demo") / demo-password
-- Network frames are not seeded: the dashboard imports them from the frames source
-- (data/frames.json by default) when you click "Afficher les logs".

INSERT INTO `ort_users` (`pseudo`, `email`, `password`, `created_at`, `role`) VALUES
  ('demo', 'demo@example.com', '$2y$12$9s03APco6qU4AXEtxiIHmeWxaP37tlKgU1KuT2ElPVE9IAsMqKwZ6', NOW(), 'abonne');

INSERT INTO `ort_message` (`email`, `nom`, `prenom`, `message`, `created_at`) VALUES
  ('claire.martin@example.com', 'Martin', 'Claire', 'Bonjour, nous souhaiterions un audit de notre réseau d''agence (une quarantaine de postes). Pouvez-vous nous recontacter ?', NOW() - INTERVAL 3 DAY),
  ('l.bernard@example.com', 'Bernard', 'Lucas', 'Est-il possible d''exporter les logs de trames au format CSV depuis le tableau de bord ?', NOW() - INTERVAL 1 DAY);

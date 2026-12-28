# LaraHome Contracts

Bibliothèque PHP 8.4+ autonome pour les plugins LaraHome. Aucun framework requis.

## Développement

    composer install
    composer test

## Premier plugin

Voir [le relais de test](tests/ContractsTest.php) pour une implémentation complète.

- PluginInterface fournit une PluginDefinition et associe chaque type local à une classe DeviceInterface. Le couple identifiant du plugin et type local reste stable même si la classe change de nom.
- DeviceInterface::id() identifie une instance dans LaraHome, indépendamment de son adresse matérielle.
- HasLifecycle est facultatif. Les activations répétées doivent être sûres et la désactivation conserve les données.
- Switchable expose le dernier état observé. La valeur null indique un état inconnu.
- CommandResult représente une étape de la commande. Conserver le même identifiant lors des mises à jour. Pending indique une attente, Sent un envoi, Confirmed une confirmation, Failed un échec et Timeout une expiration du délai.

Le registre, le transport et le rendu des widgets relèvent de l’application et de ses intégrations.

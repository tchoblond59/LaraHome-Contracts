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

## Dashboard Vue et Inertia

Les trois extensions sont facultatives. Voir [l’exemple de variateur](tests/DashboardTest.php).

- Un plugin qui implémente `ProvidesWidgets` expose des widgets. Transmettre uniquement leur `definition()` au navigateur. Le couple plugin et identifiant local désigne un type de widget. Le registre Vue résout la clé `component` parmi les composants autorisés. La capacité facultative filtre les équipements compatibles.
- Un équipement qui implémente `HasState` renvoie un instantané complet. Utiliser le même JSON pour le chargement Inertia et les mises à jour Echo. Les valeurs sont scalaires ou nulles. La disponibilité inconnue et la dernière observation inconnue valent `null`.
- Un équipement qui implémente `ProvidesActions` renvoie des actions liées à cette instance. Seules leurs définitions sont destinées au navigateur. Les paramètres JSON sont typés strictement. Un paramètre facultatif peut être omis. Les bornes numériques sont inclusives.

Après contrôle des droits et du plugin actif, le serveur sélectionne une action déclarée par son identifiant unique sur cet équipement. Il valide les paramètres avant tout envoi.

```php
$action->definition()->validate($input);
$result = $action->execute($input);
```

Une entrée invalide déclenche `InvalidArgumentException`. Le serveur traduit cette erreur en réponse de validation. Le statut `Sent` ne modifie pas le dernier état observé.

## Installation avec Composer

Le paquet `larahome/contracts` est versionné sur GitHub. Déclarer ce dépôt VCS dans le projet racine si le paquet n’est pas déjà fourni par LaraHome.

```bash
composer config repositories.larahome-contracts vcs https://github.com/tchoblond59/LaraHome-Contracts.git
composer require 'larahome/contracts:^0.4'
```

## Découpler le matériel

Un `StateReader` et un `CommandPublisher` sont liés à un seul équipement par l’application hôte. Le premier lit les observations et le second transmet une action validée. Un équipement peut donc utiliser des adaptateurs simulés en test.

Pour un relais, déclarer le type `relay`, un widget de même identifiant et de composant `switch`, les actions `on` et `off` et un état booléen `on` éventuellement inconnu. La dernière observation est fournie dans `lastSeen`. Le serveur contrôle les droits, valide les paramètres et choisit entre simulation et exécution. Le plugin reste responsable des règles du matériel, par exemple la temporisation.

## Extensions facultatives de la version 0.2

- `BatchStateProvider` reçoit une liste d’identifiants et renvoie des données indexées par identifiant. Une collection vide est un résultat valide.
- `SupportsPreview` décrit les changements simulés sans écriture ni envoi matériel.
- `HasDeviceLifecycle` accompagne la création et la suppression d’un équipement dans la transaction de l’hôte. Ne pas déclencher de commande matérielle dans ces méthodes.
- `ProvidesSettings` associe chaque type local à une route de réglages.
- `ProvidesMessageHandlers` et `ProvidesScheduledTasks` déclarent les listeners entrants et les commandes périodiques. L’hôte les enregistre une seule fois.
- Les types persistés prennent la forme `éditeur/paquet:type`. L’hôte migre les anciennes valeurs en base avant de charger les équipements.

Exécuter `composer install` puis `composer test` avec PHP 8.4 ou 8.5.

## Interface Vue depuis la version 0.3

`new WidgetDefinition('relay', 'Relais', 'switch', stateKey: 'on')` associe la clé locale du widget au composant `switch` du paquet et à la valeur principale `DeviceState::state['on']`. Sans clé explicite, l’hôte cherche `value`. Le tableau d’état complet reste accessible au composant. N’y exposer que des données destinées au navigateur. Le package PHP reste indépendant de Vue et de Laravel.

Le [guide du SDK](https://github.com/tchoblond59/LaraHome/blob/master/docs/plugins.md) décrit le point d’entrée Composer et les pages Inertia.

## Observations et MQTT depuis la version 0.3.1

Les événements du namespace `LaraHome\Contracts\Events` prennent l’identifiant entier positif du capteur dans LaraHome. Le producteur associe lui-même l’identité externe à cet identifiant.

| Événement | Sémantique |
| --- | --- |
| `MotionDetected($sensorId)` | Impulsion répétable, par exemple un PIR |
| `PresenceChanged($sensorId, $present)` | État maintenu jusqu’à sa mise à jour, y compris le départ |
| `IlluminanceChanged($sensorId, $lux)` | Mesure en lux, finie et positive ou nulle |

Un plugin implémentant `Plugins\ProvidesMqttSubscriptions` retourne avec `mqttSubscriptions()` un tableau de filtres associés à des classes `Mqtt\MessageHandler`. Le consommateur implémente `handle(string $topic, string $payload): void`. Valider les données et le capteur avant de publier une observation. Voir le [guide de l’hôte](https://github.com/tchoblond59/LaraHome/blob/master/docs/plugins.md#abonnements-mqtt).

## Descriptions de trames depuis la version 0.4

Le contrat facultatif `Plugins\ProvidesMessageDescriptions` expose
`describeMessage(Messages\MessageFrame $frame): ?Messages\MessageDescription`.
Le contexte immuable fournit node, child, command, type, ack, value et, si connus, deviceType et sensorName.
Retourner null pour une trame inconnue. Produire du texte brut et une clé d’icône, sans entrée-sortie ni commande matérielle.

`MessageMatch` classe les réponses par capteur associé (400), signature (300), type de périphérique (200), type générique (100). Le niveau natif (0) est réservé à LaraHome.
`Severity` (Info, Warning, Error) est indépendante du classement. Le maximum de toutes les réponses reste visible.

# Sibling packages own their consent contracts

Other packages integrate with laravel-consent through its public API only: `Consent::allows(string $category)` and one `ConsentDecided` event per **Consent decision**. laravel-consent ships no interface, adapter or binding for any sibling package. A package that needs consent, such as laravel-visit-analytics with its `ResolvesConsent`, defines the contract it consumes and binds its own adapter when it finds laravel-consent installed. An adapter in this package bound behind `interface_exists` would implement an interface that lives nowhere in this repository. It could be tested only against a stub, and a rename in the sibling would break it silently.

## Considered Options

- An adapter in laravel-consent bound behind `interface_exists` (the original plan, §3.3): rejected for the reasons above.
- laravel-consent owning `ResolvesConsent`: rejected because the sibling would depend on this package even for its own default cookie resolver.
- Two events, `ConsentGiven` and `ConsentWithdrawn` (the original plan, §3.8): rejected because a `reject_all` after an `accept_all` revokes consent but would arrive as "given". `ConsentDecided` carries `previous` and `state`, so a listener sees every revocation, whichever decision caused it.

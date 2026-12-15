# laravel-consent owns the personal-data holder contract

Export and erasure for a **Data subject** run through a `HoldsPersonalData` interface that lives in laravel-consent; sibling packages implement it and register their holder with the `consent.personal-data` container tag, and the **Consent log** is registered the same way. This looks like the opposite of ADR 0002, but the rule is the same: the contract belongs to the package that consumes it. In ADR 0002 the sibling consumes consent; here laravel-consent consumes holders, calling each one from `Consent::exportFor()`, `Consent::eraseFor()`, `consent:export` and `consent:erase`.

## Considered Options

- An event (`DataSubjectErasureRequested`) that siblings listen to: rejected because collecting per-holder results needs a mutable collector inside the event, and a failing listener stops the chain without reporting what was already erased. With an interface every holder runs, failures are collected, and the report says what each holder did.
- A separate contract for erasure only, with export limited to consent logs (the original plan, §3.7): rejected because an access request answered only from the consent log would be incomplete.

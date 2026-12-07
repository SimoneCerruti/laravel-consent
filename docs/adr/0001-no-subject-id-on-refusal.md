# No Consent subject id on a refusal

A **Consent subject** id is issued only when a **Consent decision** grants at least one optional **Consent category**. A `reject_all` or an empty `custom` from a browser without an id is written to the **Consent log** with a null `subject_id`, and the cookie gets no id. GDPR Art. 7(1) asks the controller to prove consent, not refusal, and the EDPB-EDPS Joint Opinion 2/2026 (para 106) recommends recording refusals with a generic flag instead of a unique identifier, so the cookie of a visitor who refused stays strictly technical.

## Consequences

- An id, once issued, stays in the cookie until withdrawal or expiry, so a later refusal by the same browser is logged under that existing id.
- Export and erasure by **Consent subject** never find anonymous refusals; they carry no identifier to find them by.

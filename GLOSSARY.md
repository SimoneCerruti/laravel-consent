# Laravel Consent

Records what a visitor allowed a site to do with cookies and third-party scripts, proves it later, and serves data-subject requests under the GDPR.

## Language

**Consent category**:
A named group of purposes a visitor can allow or refuse as a whole, such as analytics or marketing. The necessary category is always allowed.
_Avoid_: Cookie type, purpose group

**Consent decision**:
The choice a **Consent subject** makes about the **Consent categories**: accept all, reject all, a custom selection, or a withdrawal.
_Avoid_: Preference, choice

**Managed script**:
A piece of JavaScript, external or inline, that the site includes but that runs only once the **Consent subject** has granted its **Consent category**.
_Avoid_: Tracker, tag, third-party script

**Cookie declaration**:
A statement of one cookie, or similar storage in the browser, that the site uses: its name, the **Consent category** it belongs to, who receives its data, why, and for how long. Declarations are what the site's cookie policy lists.
_Avoid_: Cookie definition, storage declaration

**Service**:
A third party's product that the site loads in the browser or sends personal data to, such as an analytics tool, a payment provider or a mail sender. A Service may set cookies described by **Cookie declarations**, may run **Managed scripts**, and needs a paragraph in the site's legal pages. A Service that works only on the server counts too; what the site does by itself does not.
_Avoid_: Vendor, tracker, integration, processor

**Consent version**:
The number that identifies what a **Consent subject** was asked to decide. It changes when processing changes significantly, and a **Consent decision** made under any other version no longer counts.
_Avoid_: Policy version, banner version

**Consent log**:
The append-only record of every **Consent decision**, kept to prove later what was decided, when, and under which **Banner snapshot**.
_Avoid_: Audit log, consent history

**Banner snapshot**:
The exact texts and **Consent categories**, in one language and under one **Consent version**, that a **Consent subject** was shown when deciding.
_Avoid_: Banner version, policy version

**Consent subject**:
One browser that granted at least one **Consent category**, known only by a random identifier the package gives it. A browser that only refused is never given one. It is not a person and does not identify one. Shown to the visitor as their consent ID.
_Avoid_: Subject (alone), visitor, user

**Opt-out signal**:
A refusal the browser sends on its own, such as Global Privacy Control, that stands in for the banner while no **Consent decision** exists. It is not itself a **Consent decision** and is never recorded.
_Avoid_: Do-not-track, GPC decision

**Data subject**:
The person, in the GDPR sense, whose personal data the site holds and who may ask to export or erase it.
_Avoid_: Subject (alone), user, customer

**Personal data holder**:
A part of the site, in this package or another one, that keeps personal data about a **Data subject** and can export or erase it on request. The **Consent log** is one of them.
_Avoid_: Eraser, data store

# Data Model

## Materials state
- materialId
- field
- value
- updatedAt

## Notes
- noteId
- materialId
- noteType: campaign|editorial|fiqhi|design|motion|publishing|translation|general
- noteText
- status: open|resolved
- createdBy
- createdAt
- resolvedBy
- resolvedAt

## Activity log
- logId
- materialId
- actionType
- field
- oldValue
- newValue
- user
- timestamp

## Approval
- materialId
- approvalStatus: not_requested|pending|approved|rejected
- approvalLevel: editorial|fiqhi|production|publishing|final
- approvedBy
- approvedAt
- approvalNote
